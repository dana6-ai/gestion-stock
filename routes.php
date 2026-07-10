cat > routes/web.php << 'EOF'
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\TableauBordController;
use App\Http\Controllers\Auth\ProduitController;
use App\Http\Controllers\Auth\AchatController;
use App\Http\Controllers\Auth\VenteController;
use App\Http\Controllers\Auth\InventaireController;
use App\Http\Controllers\Auth\MouvementController;
use App\Http\Controllers\HomeController;

// Page d'accueil
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

// Routes d'authentification
Auth::routes();

// Routes protégées - nécessite d'être connecté
Route::middleware(['auth'])->group(function () {
    
    // Tableau de bord
    Route::get('/dashboard', [TableauBordController::class, 'index'])->name('dashboard');
    Route::get('/tableau-bord', [TableauBordController::class, 'index'])->name('tableau-bord');
    
    // Produits
    Route::get('/produits', [ProduitController::class, 'index'])->name('produits.index');
    Route::get('/produits/create', [ProduitController::class, 'create'])->name('produits.create');
    Route::post('/produits', [ProduitController::class, 'store'])->name('produits.store');
    Route::get('/produits/{produit}', [ProduitController::class, 'show'])->name('produits.show');
    Route::get('/produits/{produit}/edit', [ProduitController::class, 'edit'])->name('produits.edit');
    Route::put('/produits/{produit}', [ProduitController::class, 'update'])->name('produits.update');
    Route::delete('/produits/{produit}', [ProduitController::class, 'destroy'])->name('produits.destroy');
    
    // Achats
    Route::get('/achats', [AchatController::class, 'index'])->name('achats.index');
    Route::get('/achats/creer', [AchatController::class, 'create'])->name('achats.create');
    Route::post('/achats', [AchatController::class, 'store'])->name('achats.store');
    Route::get('/achats/{achat}', [AchatController::class, 'show'])->name('achats.show');
    
    // Ventes
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');
    Route::get('/ventes/creer', [VenteController::class, 'create'])->name('ventes.create');
    Route::post('/ventes', [VenteController::class, 'store'])->name('ventes.store');
    Route::get('/ventes/{vente}', [VenteController::class, 'show'])->name('ventes.show');
    
    // Inventaire
    Route::get('/inventaire', [InventaireController::class, 'index'])->name('inventaire.index');
    Route::post('/inventaire/ajuster', [InventaireController::class, 'ajuster'])->name('inventaire.ajuster');
    
    // Mouvements
    Route::get('/mouvements', [MouvementController::class, 'index'])->name('mouvements.index');
});

// Redirection après login
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Route de test
Route::get('/test', function () {
    return view('test');
});
EOF
