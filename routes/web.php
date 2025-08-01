<?php

use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Routes Publiques ( accessibles à tous )
|--------------------------------------------------------------------------
*/

// Page d'accueil principale du site
Route::get('/', [ClientController::class, 'accueil'])->name('client.accueil');

// Routes pour le catalogue et les produits
Route::get('/catalogue', [ClientController::class, 'catalogue'])->name('client.catalogue');
Route::get('/produit/{produit:slug}', [ClientController::class, 'detailProduit'])->name('client.produit.detail'); // Utilisation du slug pour une URL propre

// Routes d'authentification pour les invités (non connectés)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Routes pour les Utilisateurs Authentifiés (Clients)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Section Panier
    Route::prefix('panier')->name('client.panier.')->group(function () {
        Route::get('/', [ClientController::class, 'afficherPanier'])->name('afficher');
        Route::post('/ajouter/{produit}', [ClientController::class, 'ajouterAuPanier'])->name('ajouter');
        Route::patch('/modifier', [ClientController::class, 'modifierPanier'])->name('modifier');
        Route::delete('/supprimer/{id}', [ClientController::class, 'supprimerDuPanier'])->name('supprimer');
    });

    // Section Commande (Checkout)
    Route::prefix('commande')->name('client.commande.')->group(function () {
        Route::get('/passer', [ClientController::class, 'passerCommande'])->name('passer');
        Route::post('/confirmer', [ClientController::class, 'confirmerCommande'])->name('confirmer');
        Route::get('/succes/{commande}', [ClientController::class, 'commandeSucces'])->name('succes');
    });

    // Espace client (Profil)
    Route::prefix('profil')->name('client.profil.')->group(function () {
        Route::get('/', [ClientController::class, 'profil'])->name('index');
        Route::patch('/modifier', [ClientController::class, 'modifierProfil'])->name('modifier');
        Route::patch('/mot-de-passe', [ClientController::class, 'changerMotDePasse'])->name('password');
        Route::get('/historique', [ClientController::class, 'historique'])->name('historique');
        Route::get('/historique/{commande}', [ClientController::class, 'detailCommandeClient'])->name('detail-commande');
    });
});


/*
|--------------------------------------------------------------------------
| Routes Administrateur ( Protégées par le middleware 'admin' )
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Gestion des Produits (CRUD)
    Route::resource('produits', AdminController::class)->except(['show']); // 'resource' génère index, create, store, edit, update, destroy
    Route::get('/dashboard/sales-chart-data', [AdminController::class, 'salesChartData'])->name('dashboard.sales_chart_data');

    // Gestion des Catégories
    Route::prefix('categories')->name('categories.')->group(function(){
        Route::get('/', [AdminController::class, 'categories'])->name('index');
        Route::post('/', [AdminController::class, 'storeCategorie'])->name('store');
        Route::put('/{category}', [AdminController::class, 'updateCategorie'])->name('update');
        Route::delete('/{category}', [AdminController::class, 'supprimerCategorie'])->name('destroy');
    });

    // Gestion des Commandes
    Route::prefix('commandes')->name('commandes.')->group(function(){
        Route::get('/', [AdminController::class, 'commandes'])->name('index');
        Route::get('/{commande}', [AdminController::class, 'detailCommande'])->name('show');
        Route::patch('/{commande}/statut', [AdminController::class, 'changerStatutCommande'])->name('statut');
        Route::patch('/{commande}/paiement', [AdminController::class, 'marquerPaye'])->name('paiement');
        Route::get('/{commande}/facture/telecharger', [AdminController::class, 'telechargerFacture'])->name('facture.telecharger');
    });

    // Gestion des Utilisateurs
    Route::prefix('utilisateurs')->name('utilisateurs.')->group(function(){
        Route::get('/', [AdminController::class, 'utilisateurs'])->name('index');
        Route::get('/{user}', [AdminController::class, 'detailUtilisateur'])->name('show');
    });

});
