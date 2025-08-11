<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\{
    ProfileController,
    EnfantController,
    CategorieController,
    DashboardController,
    UserController,
    MessagerieController,
    CallController,
    AdminDashboardController
};
use App\Http\Middleware\IsAdmin; // <- ajoute ce middleware si besoin

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ✅ Page d'accueil
Route::get('/', fn () => view('welcome'));

// ✅ Dashboard utilisateur après login
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ✅ Authentification + Profil
Route::middleware('auth')->group(function () {

    // 👤 Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🧒 Gestion des enfants
    Route::get('/enfants', fn () => redirect()->route('enfants.filtrer'));
    Route::get('/enfants/filtrer', [EnfantController::class, 'filtrer'])->name('enfants.filtrer');
    Route::get('/enfants/filtrer/pdf', [EnfantController::class, 'filtrerPdf'])->name('enfants.filtrer.pdf');
    Route::resource('enfants', EnfantController::class);

    // 🗂️ Catégories
    Route::resource('categories', CategorieController::class)->parameters([
        'categories' => 'categorie'
    ]);

    // 📨 Messagerie
    Route::get('/messageries/{active?}', [MessagerieController::class, 'index'])->name('messageries.index');
    Route::get('/messageries/start/{user}', [MessagerieController::class, 'start'])->name('messageries.start');
    Route::post('/messageries/{messagerie}/send', [MessagerieController::class, 'sendMessage'])->name('messageries.sendMessage');
    Route::post('/messageries', [MessagerieController::class, 'store'])->name('messageries.store');
    Route::get('/messageries/{echange}/show', [MessagerieController::class, 'show'])->name('messageries.show');

    // 📤 Export des stats
    Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('dashboard.export');

    // 📞 Appel vidéo
    Route::get('/call/{user}', [CallController::class, 'show'])->name('call.show');
    Route::post('/call/signal', [CallController::class, 'signal'])->name('call.signal');
});

// ✅ Appels WebSocket Broadcast
Broadcast::channel('appel.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
Broadcast::channel('presence.users', function ($user) {
    return ['id' => $user->id, 'name' => $user->name];
});

// ✅ Admin uniquement
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{user}/promote', [UserController::class, 'promote'])->name('admin.users.promote');
});

// ✅ Auth routes Laravel Breeze
require __DIR__.'/auth.php';
