<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Inventory;
use App\Models\OutgoingRequest;
use App\Models\OutgoingRequestItem;
use App\Models\Sparepart;
use App\Models\SparepartCategory;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutgoingRequestTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create shared master records for outgoing request tests.
     *
     * @return array{admin: User, staff: User, department: Department, sparepart: Sparepart, inventory: Inventory}
     */
    private function seedOutgoingFixture(int $initialStock = 30): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $staff = User::factory()->create(['role' => 'staff']);

        $department = Department::query()->create([
            'department_code' => 'DEPT-PROD',
            'name' => 'Produksi',
            'description' => 'Departemen Produksi',
        ]);

        $category = SparepartCategory::query()->create([
            'category_code' => 'CAT-BUSI',
            'name' => 'Busi',
            'description' => 'Kategori Busi',
        ]);

        $sparepart = Sparepart::query()->create([
            'category_id' => $category->id,
            'part_number' => 'TVS-BUSI-001',
            'name' => 'Busi TVS Original',
            'unit' => 'pcs',
        ]);

        $inventory = Inventory::query()->create([
            'sparepart_id' => $sparepart->id,
            'quantity' => $initialStock,
            'minimum_stock' => 5,
            'location' => 'Rak A1',
        ]);

        return compact('admin', 'staff', 'department', 'sparepart', 'inventory');
    }

    public function test_valid_outgoing_request_is_created_as_pending_without_changing_stock(): void
    {
        $fixture = $this->seedOutgoingFixture(30);

        $response = $this->actingAs($fixture['staff'])->post(route('outgoing.store'), [
            'department_id' => $fixture['department']->id,
            'notes' => 'Kebutuhan servis rutin',
            'items' => [
                [
                    'sparepart_id' => $fixture['sparepart']->id,
                    'quantity_requested' => 15,
                ],
            ],
        ]);

        $response->assertRedirect(route('outgoing.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('outgoing_requests', [
            'department_id' => $fixture['department']->id,
            'requested_by' => $fixture['staff']->id,
            'status' => 'pending',
        ]);

        $this->assertSame(30, $fixture['inventory']->fresh()->quantity);
        $this->assertSame(0, StockTransaction::query()->count());
    }

    public function test_outgoing_request_rejects_zero_negative_or_excessive_quantity(): void
    {
        $fixture = $this->seedOutgoingFixture(10);

        foreach ([0, -5, 15] as $invalidQty) {
            $response = $this->actingAs($fixture['staff'])
                ->from(route('outgoing.create'))
                ->post(route('outgoing.store'), [
                    'department_id' => $fixture['department']->id,
                    'items' => [
                        [
                            'sparepart_id' => $fixture['sparepart']->id,
                            'quantity_requested' => $invalidQty,
                        ],
                    ],
                ]);

            $response->assertRedirect(route('outgoing.create'));
            $response->assertSessionHasErrors('items.0.quantity_requested');
        }

        $this->assertSame(0, OutgoingRequest::query()->count());
    }

    public function test_admin_can_approve_outgoing_request_and_deduct_stock_once(): void
    {
        $fixture = $this->seedOutgoingFixture(30);

        $outgoing = OutgoingRequest::query()->create([
            'request_code' => 'OUT-TEST-001',
            'department_id' => $fixture['department']->id,
            'requested_by' => $fixture['staff']->id,
            'status' => 'pending',
            'notes' => 'Ambil busi 15',
        ]);

        OutgoingRequestItem::query()->create([
            'outgoing_request_id' => $outgoing->id,
            'sparepart_id' => $fixture['sparepart']->id,
            'quantity_requested' => 15,
        ]);

        $response = $this->actingAs($fixture['admin'])->post(route('outgoing.issue', $outgoing));

        $response->assertRedirect(route('outgoing.index'));
        $response->assertSessionHas('success');

        $this->assertSame('issued', $outgoing->fresh()->status);
        $this->assertSame(15, $fixture['inventory']->fresh()->quantity);

        $this->assertDatabaseHas('outgoing_validations', [
            'outgoing_request_id' => $outgoing->id,
            'validated_by' => $fixture['admin']->id,
            'status' => 'approved',
        ]);

        $this->assertDatabaseHas('stock_transactions', [
            'inventory_id' => $fixture['inventory']->id,
            'transaction_type' => 'out',
            'quantity' => 15,
            'stock_before' => 30,
            'stock_after' => 15,
            'performed_by' => $fixture['admin']->id,
        ]);
    }

    public function test_admin_can_reject_outgoing_request_without_changing_stock(): void
    {
        $fixture = $this->seedOutgoingFixture(30);

        $outgoing = OutgoingRequest::query()->create([
            'request_code' => 'OUT-TEST-002',
            'department_id' => $fixture['department']->id,
            'requested_by' => $fixture['staff']->id,
            'status' => 'pending',
        ]);

        OutgoingRequestItem::query()->create([
            'outgoing_request_id' => $outgoing->id,
            'sparepart_id' => $fixture['sparepart']->id,
            'quantity_requested' => 10,
        ]);

        $response = $this->actingAs($fixture['admin'])->post(route('outgoing.reject', $outgoing), [
            'notes' => 'Melebihi kuota bulanan departemen',
        ]);

        $response->assertRedirect(route('outgoing.index'));
        $response->assertSessionHas('success');

        $this->assertSame('rejected', $outgoing->fresh()->status);
        $this->assertSame(30, $fixture['inventory']->fresh()->quantity);
        $this->assertSame(0, StockTransaction::query()->count());

        $this->assertDatabaseHas('outgoing_validations', [
            'outgoing_request_id' => $outgoing->id,
            'validated_by' => $fixture['admin']->id,
            'status' => 'rejected',
            'notes' => 'Melebihi kuota bulanan departemen',
        ]);
    }

    public function test_approving_same_outgoing_request_twice_does_not_deduct_stock_again(): void
    {
        $fixture = $this->seedOutgoingFixture(30);

        $outgoing = OutgoingRequest::query()->create([
            'request_code' => 'OUT-TEST-003',
            'department_id' => $fixture['department']->id,
            'requested_by' => $fixture['staff']->id,
            'status' => 'pending',
        ]);

        OutgoingRequestItem::query()->create([
            'outgoing_request_id' => $outgoing->id,
            'sparepart_id' => $fixture['sparepart']->id,
            'quantity_requested' => 10,
        ]);

        $this->actingAs($fixture['admin'])->post(route('outgoing.issue', $outgoing));
        $secondResponse = $this->actingAs($fixture['admin'])->post(route('outgoing.issue', $outgoing));

        $secondResponse->assertRedirect(route('outgoing.index'));
        $secondResponse->assertSessionHasErrors('outgoing');

        $this->assertSame(20, $fixture['inventory']->fresh()->quantity);
        $this->assertSame(1, StockTransaction::query()->count());
    }

    public function test_approve_fails_safely_if_stock_drops_before_approval(): void
    {
        $fixture = $this->seedOutgoingFixture(20);

        $outgoing = OutgoingRequest::query()->create([
            'request_code' => 'OUT-TEST-004',
            'department_id' => $fixture['department']->id,
            'requested_by' => $fixture['staff']->id,
            'status' => 'pending',
        ]);

        OutgoingRequestItem::query()->create([
            'outgoing_request_id' => $outgoing->id,
            'sparepart_id' => $fixture['sparepart']->id,
            'quantity_requested' => 15,
        ]);

        $fixture['inventory']->update(['quantity' => 5]);

        $response = $this->actingAs($fixture['admin'])->post(route('outgoing.issue', $outgoing));

        $response->assertRedirect(route('outgoing.index'));
        $response->assertSessionHasErrors('outgoing');

        $this->assertSame('pending', $outgoing->fresh()->status);
        $this->assertSame(5, $fixture['inventory']->fresh()->quantity);
        $this->assertSame(0, StockTransaction::query()->count());
    }

    public function test_non_admin_cannot_approve_or_reject_outgoing_request(): void
    {
        $fixture = $this->seedOutgoingFixture(30);

        $outgoing = OutgoingRequest::query()->create([
            'request_code' => 'OUT-TEST-005',
            'department_id' => $fixture['department']->id,
            'requested_by' => $fixture['staff']->id,
            'status' => 'pending',
        ]);

        OutgoingRequestItem::query()->create([
            'outgoing_request_id' => $outgoing->id,
            'sparepart_id' => $fixture['sparepart']->id,
            'quantity_requested' => 5,
        ]);

        $this->actingAs($fixture['staff'])
            ->post(route('outgoing.issue', $outgoing))
            ->assertForbidden();

        $this->actingAs($fixture['staff'])
            ->post(route('outgoing.reject', $outgoing), ['notes' => 'Coba tolak'])
            ->assertForbidden();

        $this->assertSame('pending', $outgoing->fresh()->status);
        $this->assertSame(30, $fixture['inventory']->fresh()->quantity);
    }
}
