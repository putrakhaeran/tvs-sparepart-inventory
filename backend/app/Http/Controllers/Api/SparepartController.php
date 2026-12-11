<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SparepartController extends Controller
{
    // Menampilkan seluruh data sparepart
    public function index()
    {
        $spareparts = Sparepart::with([
            'category',
            'inventories',
        ])->get();

        return response()->json([
            'message' => 'Data sparepart berhasil diambil.',
            'data' => $spareparts,
        ]);
    }

    // Menampilkan detail satu sparepart
    public function show(Sparepart $sparepart)
    {
        $sparepart->load([
            'category',
            'suppliers',
            'inventories',
        ]);

        return response()->json([
            'message' => 'Detail sparepart berhasil diambil.',
            'data' => $sparepart,
        ]);
    }

    // Menambahkan sparepart baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:sparepart_categories,id',
            'part_number' => 'required|string|max:255|unique:spareparts,part_number',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
        ]);

        $sparepart = Sparepart::create($validated);

        return response()->json([
            'message' => 'Sparepart berhasil ditambahkan.',
            'data' => $sparepart,
        ], 201);
    }

    // Mengubah data sparepart
    public function update(Request $request, Sparepart $sparepart)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:sparepart_categories,id',
            'part_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('spareparts', 'part_number')
                    ->ignore($sparepart->id),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
        ]);

        $sparepart->update($validated);

        return response()->json([
            'message' => 'Sparepart berhasil diperbarui.',
            'data' => $sparepart,
        ]);
    }

    // Menghapus sparepart
    public function destroy(Sparepart $sparepart)
    {
        if (
            $sparepart->inventories()->exists() ||
            $sparepart->suppliers()->exists()
        ) {
            return response()->json([
                'message' => 'Sparepart tidak dapat dihapus karena masih memiliki data terkait.',
            ], 409);
        }

        $sparepart->delete();

        return response()->json([
            'message' => 'Sparepart berhasil dihapus.',
        ]);
    }
}
