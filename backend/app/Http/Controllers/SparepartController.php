<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function index(): View
    {
        $spareparts = Sparepart::with([
                'category',
                'inventories',
            ])
            ->orderBy('name')
            ->get();

        return view('sparepart.index', compact('spareparts'));
    }
}