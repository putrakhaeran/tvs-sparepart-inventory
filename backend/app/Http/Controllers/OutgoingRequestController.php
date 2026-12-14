<?php

namespace App\Http\Controllers;

use App\Models\OutgoingRequest;
use Illuminate\Http\Request;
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
}