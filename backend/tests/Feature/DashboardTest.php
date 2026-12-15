<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\IncomingRequest;
use App\Models\Inventory;
use App\Models\OutgoingRequest;
use App\Models\Sparepart;
use App\Models\SparepartCategory;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin Gudang TVS',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboard.index');
        $response->assertSee('Dashboard Operasional');
        $response->assertSee('Barang Masuk');
        $response->assertSee('Barang Keluar');
        $response->assertSee('Permintaan Pending');
        $response->assertSee('Stok Kritis');
        $response->assertSee('Total Jenis Sparepart');
        $response->assertSee('Total Stok');
        $response->assertSee('Admin Gudang TVS');
    }

    public function test_dashboard_displays_accurate_database_metrics(): void
    {
        $user = User::factory()->create();

        $category = SparepartCategory::query()->create([
            'category_code' => 'CAT-BUSI',
            'name' => 'Busi',
            'description' => 'Kategori busi motor TVS',
        ]);

        $sparepart = Sparepart::query()->create([
            'part_number' => 'SP-001',
            'name' => 'Busi Racing TVS',
            'category_id' => $category->id,
            'unit' => 'pcs',
            'description' => 'Busi standar',
        ]);

        Inventory::query()->create([
            'sparepart_id' => $sparepart->id,
            'quantity' => 5,
            'minimum_stock' => 10,
            'location' => 'Rak A1',
        ]);

        $supplier = Supplier::query()->create([
            'supplier_code' => 'SUP-001',
            'name' => 'PT Suku Cadang Nusantara',
            'phone' => '08123456789',
            'email' => 'supplier@example.com',
            'address' => 'Jakarta',
        ]);

        $department = Department::query()->create([
            'department_code' => 'DEPT-PROD',
            'name' => 'Produksi',
            'description' => 'Departemen Produksi',
        ]);

        IncomingRequest::query()->create([
            'request_code' => 'INC-001',
            'supplier_id' => $supplier->id,
            'requested_by' => $user->id,
            'status' => 'pending',
        ]);

        OutgoingRequest::query()->create([
            'request_code' => 'OUT-001',
            'department_id' => $department->id,
            'requested_by' => $user->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('metrics', function (array $metrics): bool {
            return $metrics['totalSparepartTypes'] === 1
                && $metrics['totalStock'] === 5
                && $metrics['lowStockCount'] === 1
                && $metrics['outgoingRequestsCount'] === 1
                && $metrics['pendingRequestsCount'] === 2
                && $metrics['totalSuppliers'] === 1
                && $metrics['totalDepartments'] === 1;
        });
        $response->assertSee('Busi Racing TVS');
    }

    public function test_authenticated_user_can_still_access_sparepart_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('sparepart.index'));

        $response->assertStatus(200);
        $response->assertViewIs('sparepart.index');
    }
}
