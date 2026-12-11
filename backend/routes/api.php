<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\Api\SparepartController;
use App\Models\SparepartCategory;

Route::post('/login', function (Request $request) {

    $credentials = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $user = User::where('username', $credentials['username'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return response()->json([
            'message' => 'Username atau password salah.'
        ], 401);
    }

    $token = $user->createToken('flutter-app')->plainTextToken;

    return response()->json([
        'message' => 'Login berhasil.',
        'token' => $token,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ],
    ]);
});

Route::middleware('auth:sanctum')->group(function () {
        // Mengambil seluruh kategori sparepart
    Route::get('/sparepart-categories', function () {
        $categories = SparepartCategory::orderBy('name')->get([
            'id',
            'category_code',
            'name',
            'description',
        ]);

        return response()->json([
            'message' => 'Data kategori berhasil diambil.',
            'data' => $categories,
        ]);
    });

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.'
        ]);
    });

    // API CRUD Sparepart
    Route::apiResource('spareparts', SparepartController::class);

});
