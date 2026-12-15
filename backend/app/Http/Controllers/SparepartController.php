<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use Illuminate\View\View;

class SparepartController extends Controller
{
    /**
     * Display the sparepart inventory list.
     */
    public function index(): View
    {
        $spareparts = Sparepart::with('category')
            ->orderBy('name')
            ->get();

        return view('sparepart.index', compact('spareparts'));
    }
}
