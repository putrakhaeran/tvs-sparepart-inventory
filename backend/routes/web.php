use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OutgoingRequestController;
use Illuminate\Support\Facades\Route;

// ...

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/sparepart', [DashboardController::class, 'index'])
        ->name('sparepart.index');

    Route::get('/barang-keluar', [OutgoingRequestController::class, 'index'])
        ->name('outgoing.index');
});