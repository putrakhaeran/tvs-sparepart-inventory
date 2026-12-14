<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\OutgoingRequest;
use App\Models\OutgoingRequestItem;
use App\Models\Sparepart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OutgoingRequestController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $query = OutgoingRequest::with([
            'department',
            'requester',
            'items.sparepart.inventories',
        ])->latest();

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('request_code', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($deptQuery) use ($search) {
                        $deptQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('department_code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('items.sparepart', function ($partQuery) use ($search) {
                        $partQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('part_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $outgoingRequests = $query->paginate(10)->withQueryString();

        return view('outgoing.index', compact('outgoingRequests', 'search', 'status'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        $spareparts = Sparepart::with('inventories')->orderBy('name')->get();

        return view('outgoing.create', compact('departments', 'spareparts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sparepart_id' => ['required', 'integer', 'exists:spareparts,id', 'distinct'],
            'items.*.quantity_requested' => ['required', 'integer', 'min:1'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {
            $requestCode = 'OUT-' . now()->format('Ymd-His') . '-' . strtoupper(Str::random(3));

            $outgoingRequest = OutgoingRequest::create([
                'request_code' => $requestCode,
                'department_id' => $validated['department_id'],
                'requested_by' => auth()->id(),
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                OutgoingRequestItem::create([
                    'outgoing_request_id' => $outgoingRequest->id,
                    'sparepart_id' => $item['sparepart_id'],
                    'quantity_requested' => $item['quantity_requested'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('outgoing.index')
            ->with('success', 'Permintaan barang keluar berhasil diajukan dengan status PENDING.');
    }
}