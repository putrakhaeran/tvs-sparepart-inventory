<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\SparepartCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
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

        $categories = SparepartCategory::withCount('spareparts')
            ->orderBy('name')
            ->get();

        return view('sparepart.index', compact(
            'spareparts',
            'categories'
        ));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $request->merge([
            'category_code' => strtoupper(trim($request->input('category_code', ''))),
            'name' => trim($request->input('name', '')),
        ]);

        $validated = $request->validate([
            'category_code' => [
                'required',
                'string',
                'max:255',
                'unique:sparepart_categories,category_code',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:sparepart_categories,name',
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        SparepartCategory::create($validated);

        return redirect()
            ->route('sparepart.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }
}