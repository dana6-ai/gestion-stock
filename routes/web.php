<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\TableauBordController;
use App\Http\Controllers\Auth\ProduitController;
use App\Http\Controllers\Auth\AchatController;
use App\Http\Controllers\Auth\VenteController;
use App\Http\Controllers\Auth\InventaireController;
use App\Http\Controllers\Auth\MouvementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User\ProduitController as UserProduitController;
use App\Http\Controllers\User\ProfilController;

// Page d'accueil
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return view('welcome');
});

// Routes d'authentification
Auth::routes();

// ============================================
// ROUTES ADMIN - UNIQUEMENT POUR LES ADMINS
// ============================================
Route::middleware(['auth', 'checkrole:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [TableauBordController::class, 'index'])->name('dashboard');
    Route::get('/tableau-bord', [TableauBordController::class, 'index'])->name('tableau-bord');
    
    Route::resource('produits', ProduitController::class);
    
    Route::get('/achats', [AchatController::class, 'index'])->name('achats.index');
    Route::get('/achats/creer', [AchatController::class, 'create'])->name('achats.create');
    Route::post('/achats', [AchatController::class, 'store'])->name('achats.store');
    Route::get('/achats/{achat}', [AchatController::class, 'show'])->name('achats.show');
    
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
    Route::get('/ventes/creer', [VenteController::class, 'create'])->name('ventes.create');
    Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');
    Route::get('/ventes/{vente}', [VenteController::class, 'show'])->name('ventes.show');
    
    Route::get('/inventaire', [InventaireController::class, 'index'])->name('inventaire.index');
    Route::post('/inventaire/ajuster', [InventaireController::class, 'ajuster'])->name('inventaire.ajuster');
    
    Route::get('/mouvements', [MouvementController::class, 'index'])->name('mouvements.index');
});

// ============================================
// ROUTES UTILISATEUR - POUR TOUS LES UTILISATEURS
// ============================================
Route::middleware(['auth'])->prefix('utilisateur')->name('utilisateur.')->group(function () {
    Route::get('/produits', [UserProduitController::class, 'index'])->name('produits.index');
    Route::get('/produits/{produit}', [UserProduitController::class, 'show'])->name('produits.show');
    Route::post('/panier/ajouter', [UserProduitController::class, 'ajouterPanier'])->name('panier.ajouter');
    Route::get('/panier', [UserProduitController::class, 'panier'])->name('panier');
    Route::post('/panier/supprimer', [UserProduitController::class, 'supprimerPanier'])->name('panier.supprimer');
    Route::post('/commande/passer', [UserProduitController::class, 'passerCommande'])->name('commande.passer');
    Route::get('/commandes', [UserProduitController::class, 'commandes'])->name('commandes');
    Route::get('/facture/{vente}', [UserProduitController::class, 'facture'])->name('facture');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

// Redirection après login
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Route de test
Route::get('/test', function () {
    return '✅ Le serveur fonctionne !';
});

// ============================================
// ADMIN - GESTION DES UTILISATEURS
// ============================================
Route::middleware(['auth', 'checkrole:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/toggle-role', [App\Http\Controllers\Admin\UserController::class, 'toggleRole'])->name('users.toggle-role');
});
// Routes pour la gestion des ventes (admin)
Route::middleware(['auth', 'checkrole:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/ventes/{vente}/statut', [App\Http\Controllers\Auth\VenteController::class, 'updateStatut'])->name('ventes.statut');
});
