<?php

namespace App\Http\Controllers;

use App\Models\Sparepart;
use App\Models\SparepartCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function adjustStock(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sparepart_id' => ['required', 'integer', 'exists:spareparts,id'],
            'delta' => ['required', 'integer', 'in:-1,1'],
        ]);

        DB::transaction(function () use ($validated) {
            $sparepart = Sparepart::with('inventories')->findOrFail($validated['sparepart_id']);
            $delta = (int) $validated['delta'];

            if ($delta > 0) {
                $inventory = $sparepart->inventories()->orderBy('id')->first();
                if ($inventory) {
                    $inventory->increment('quantity', $delta);
                } else {
                    $sparepart->inventories()->create(['quantity' => $delta]);
                }
            } else {
                $remaining = abs($delta);
                $batches = $sparepart->inventories()
                    ->where('quantity', '>', 0)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($batches as $batch) {
                    if ($remaining <= 0) {
                        break;
                    }
                    $take = min($remaining, (int) $batch->quantity);
                    $batch->decrement('quantity', $take);
                    $remaining -= $take;
                }
            }
        });

        return redirect()
            ->route('sparepart.index')
            ->with('success', 'Stok sparepart berhasil diperbarui.');
    }
}