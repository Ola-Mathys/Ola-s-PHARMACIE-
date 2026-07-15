<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicamentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\GestionCommandeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use App\Http\Controllers\ClientProfileController;
use App\Http\Controllers\ClientCommandeController;
use App\Http\Controllers\AdminClientCommandeController;
use App\Http\Controllers\FournisseurDashboardController;
use App\Http\Controllers\FournisseurCommandeController;
use App\Http\Controllers\FournisseurProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil → redirige vers login
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes d'authentification (générées par Breeze)
require __DIR__.'/auth.php';

// ============================
// Routes accessibles à tous les utilisateurs connectés (y compris client et fournisseur)
// ============================
Route::middleware(['auth', 'role.redirect'])->group(function () {

    // Dashboard (accessible à tous les rôles, mais avec des données différentes selon le rôle)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (accessible à tous)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');

    // Notifications (en closure)
    Route::get('/notifications', function () {
        $notifications = auth()->user()->notifications()->limit(20)->get();
        $unreadCount = auth()->user()->unreadNotifications()->count();
        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    })->name('notifications.index');

    Route::post('/notifications/mark-read', function (Request $request) {
        $notificationId = $request->input('id');
        if ($notificationId) {
            auth()->user()->notifications()->where('id', $notificationId)->first()?->markAsRead();
        } else {
            auth()->user()->unreadNotifications->markAsRead();
        }
        return response()->json(['success' => true]);
    })->name('notifications.mark-read');
});

// ============================
// Routes pour les portails Client et Fournisseur (hors du groupe admin/pharmacien)
// ============================
Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', function () {
        return view('client.dashboard');
    })->name('dashboard');

    Route::get('/factures', function () {
        return view('client.factures');
    })->name('factures');

    Route::get('/profil', [ClientProfileController::class, 'index'])->name('profile.index');
    Route::get('/profil/edit', [ClientProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ClientProfileController::class, 'update'])->name('profile.update');

    Route::get('/commandes/{id}/paiement', [ClientCommandeController::class, 'showPaiement'])->name('commandes.paiement');
    Route::post('/commandes/{id}/paiement', [ClientCommandeController::class, 'effectuerPaiement'])->name('commandes.effectuerPaiement');

    Route::get('/commandes', [ClientCommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/create', [ClientCommandeController::class, 'create'])->name('commandes.create');
    Route::post('/commandes', [ClientCommandeController::class, 'store'])->name('commandes.store');
    Route::get('/commandes/{id}', [ClientCommandeController::class, 'show'])->name('commandes.show');
    Route::post('/commandes/ajouter-panier', [ClientCommandeController::class, 'ajouterPanier'])->name('commandes.ajouterPanier');
    Route::post('/commandes/ajouter-multiple', [ClientCommandeController::class, 'ajouterMultiple'])->name('commandes.ajouterMultiple');
    Route::post('/commandes/retirer-panier', [ClientCommandeController::class, 'retirerPanier'])->name('commandes.retirerPanier');
    Route::post('/commandes/vider-panier', [ClientCommandeController::class, 'viderPanier'])->name('commandes.viderPanier');
    
});

Route::middleware(['auth', 'role:fournisseur'])->prefix('fournisseur')->name('fournisseur.')->group(function () {
    Route::get('/dashboard', function () {
        return view('fournisseur.dashboard');
    })->name('dashboard');

    Route::get('/commandes', function () {
        return view('fournisseur.commandes');
    })->name('commandes');

    Route::get('/profil', function () {
        return view('fournisseur.profile');
    })->name('profile');
});

// ============================
// Routes réservées aux rôles admin et pharmacien (back-office)
// ============================
Route::middleware(['auth', 'role:admin,pharmacien'])->group(function () {

    // Médicaments
    Route::get('/medicaments/search', [MedicamentController::class, 'search'])->name('medicaments.search');
    Route::resource('medicaments', MedicamentController::class);
    Route::get('/medicaments/export/excel', [MedicamentController::class, 'exportExcel'])->name('medicaments.export.excel');
    Route::get('/medicaments/export/pdf', [MedicamentController::class, 'exportPdf'])->name('medicaments.export.pdf');

    // Clients
    Route::resource('clients', ClientController::class)->except(['show']);
    Route::get('/clients/search', [ClientController::class, 'search'])->name('clients.search');
    Route::get('/clients/export/excel', [ClientController::class, 'exportExcel'])->name('clients.export.excel');

    // Ventes
    Route::resource('ventes', VenteController::class)->except(['edit', 'update']);
    Route::get('/ventes/{vente}/pdf', [VenteController::class, 'generatePdf'])->name('ventes.pdf');
    Route::get('/ventes/{id}/email', [VenteController::class, 'sendFactureByEmail'])->name('ventes.email');
    Route::get('/ventes/export/excel', [VenteController::class, 'exportExcel'])->name('ventes.export.excel');

    // Fournisseurs
    Route::resource('fournisseurs', FournisseurController::class);

    // Commandes
    Route::resource('commandes', GestionCommandeController::class);
    Route::post('/commandes/{id}/recevoir', [GestionCommandeController::class, 'recevoir'])->name('commandes.recevoir');
    Route::post('/commandes/{id}/annuler', [GestionCommandeController::class, 'annuler'])->name('commandes.annuler');
    Route::get('/commandes/export/excel', [GestionCommandeController::class, 'exportExcel'])->name('commandes.export.excel');
});

// ============================
// Routes réservées à l'admin uniquement
// ============================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/rapports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/rapports/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
});

// Commandes clients (admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/commandes', [AdminClientCommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/{id}', [AdminClientCommandeController::class, 'show'])->name('commandes.show');
    Route::post('/commandes/{id}/valider', [AdminClientCommandeController::class, 'valider'])->name('commandes.valider');
    Route::post('/commandes/{id}/envoyer-fournisseur', [AdminClientCommandeController::class, 'envoyerFournisseur'])->name('commandes.envoyerFournisseur');
    Route::post('/commandes/{id}/livrer', [AdminClientCommandeController::class, 'livrer'])->name('commandes.livrer');
    Route::post('/commandes/{id}/envoyer-facture', [AdminClientCommandeController::class, 'envoyerFacture'])->name('commandes.envoyerFacture');
    Route::get('/commandes/{id}/facture-pdf', [AdminClientCommandeController::class, 'telechargerFacture'])->name('commandes.facturePdf');
});

Route::middleware(['auth', 'role:fournisseur'])->prefix('fournisseur')->name('fournisseur.')->group(function () {
    Route::get('/dashboard', [FournisseurDashboardController::class, 'index'])->name('dashboard');
    Route::get('/commandes', [FournisseurCommandeController::class, 'index'])->name('commandes.index');
    Route::get('/commandes/{id}', [FournisseurCommandeController::class, 'show'])->name('commandes.show');
    Route::get('/profil', [FournisseurProfileController::class, 'index'])->name('profile.index');
    Route::get('/profil/edit', [FournisseurProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [FournisseurProfileController::class, 'update'])->name('profile.update');
});