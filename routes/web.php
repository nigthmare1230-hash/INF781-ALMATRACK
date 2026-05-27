<?php


use App\Http\Controllers\MovementController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return redirect()->route('dashboard');
});


Route::middleware('auth')->get('/dashboard', function () {
    /** @var \App\Models\User $user */ 
    $user      = Auth::user(); 
    $roles     = $user->getRoleNames();
    $permisos  = $user->getAllPermissions()->pluck('name');

    return view('dashboard', compact('user', 'roles', 'permisos'));
})->name('dashboard');

Route::middleware('auth')->resource('products', ProductController::class);

Route::middleware('auth')->group(function () {
    Route::resource('movements', MovementController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/movements/{movement}/aprobar', [MovementController::class, 'aprobar'])
        ->name('movements.aprobar');
});

Route::middleware('auth')->resource('roles', RoleController::class);

require __DIR__.'/auth.php';