<?php

use App\Models\Supplier;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\StockTransactionController;
use App\Http\Controllers\Api\OutgoingValidationController;
use App\Http\Controllers\Api\OutgoingRequestController;
use App\Http\Controllers\Api\IncomingValidationController;
use App\Http\Controllers\Api\IncomingGoodController;
use App\Http\Controllers\Api\IncomingRequestController;
use App\Http\Controllers\Api\RagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\Api\SparepartController;
use App\Models\SparepartCategory;
use App\Http\Controllers\Api\OcrValidationController;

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

    // API Daftar Supplier
    Route::get('/suppliers', function (Request $request) {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat melihat daftar supplier.',
            ], 403);
        }

        $suppliers = Supplier::orderBy('name')->get([
            'id',
            'supplier_code',
            'name',
            'contact_person',
            'phone',
            'email',
            'address',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Daftar supplier berhasil diambil.',
            'data' => $suppliers,
        ], 200);
    });

    // API Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/stock-transactions', [StockTransactionController::class, 'index']);

    Route::get('/stock-transactions/{id}', [StockTransactionController::class, 'show'])
        ->whereNumber('id');

    Route::post('/outgoing-validations', [OutgoingValidationController::class, 'store']);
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

    Route::post(
        '/spareparts/extract-ocr',
        [OcrValidationController::class, 'extractInvoice']
    );

    // API CRUD Sparepart
    Route::apiResource('spareparts', SparepartController::class);

    // API Validasi Sparepart dari OCR
    Route::post(
    '/spareparts/validate-ocr',
    [OcrValidationController::class, 'validateSpareparts']


);

// API Pencarian Sparepart melalui RAG
Route::post(
    '/rag/search',
    [RagController::class, 'search']
);

// API Daftar Pengajuan Barang Masuk
Route::get(
    '/incoming-requests',
    [IncomingRequestController::class, 'index']
);

// API Pengajuan Barang Masuk dari OCR
Route::post(
    '/incoming-requests/from-ocr',
    [IncomingRequestController::class, 'store']
);

// API Penerimaan Barang Masuk
Route::post(
    '/incoming-goods',
    [IncomingGoodController::class, 'store']
);

// API Validasi Barang Masuk
Route::post(
    '/incoming-validations',
    [IncomingValidationController::class, 'store']
);

// API Daftar Permintaan Barang Keluar
Route::get(
    '/outgoing-requests',
    [OutgoingRequestController::class, 'index']
);

// API Pengajuan Barang Keluar
Route::post(
    '/outgoing-requests',
    [OutgoingRequestController::class, 'store']
);

});
