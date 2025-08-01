<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
// Pensez à décommenter ces lignes quand vous configurerez Mailtrap
 use App\Mail\NotificationMail;
 use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    // === DASHBOARD & STATISTIQUES ===

    public function dashboard()
    {
        $totalClients = User::where('role', 'client')->count();
        $totalCommandes = Commande::count();
        $commandesEnAttente = Commande::whereIn('statut', ['en_attente', 'confirmée'])->count();
        $chiffreAffaires = Commande::where('statut', 'livrée')->whereHas('paiement', fn($q) => $q->where('statut', 'payé'))->sum('montant_total');

        $produitsPopulaires = DB::table('articles_commande')
            ->select('nom_produit', DB::raw('SUM(quantite) as total_ventes'))
            ->join('commandes', 'articles_commande.commande_id', '=', 'commandes.id')
            ->where('commandes.statut', '!=', 'annulée')
            ->groupBy('nom_produit')
            ->orderByDesc('total_ventes')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalClients', 'totalCommandes', 'commandesEnAttente', 'chiffreAffaires', 'produitsPopulaires'));
    }

    // === GESTION DES PRODUITS (CRUD) ===

    public function index(Request $request)
    {
        $query = Produit::with('category')->latest();
        if ($recherche = $request->input('recherche')) {
            $query->where('nom', 'like', "%{$recherche}%");
        }
        $produits = $query->paginate(10)->withQueryString();
        return view('admin.produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Category::orderBy('nom')->get();
        return view('admin.produits.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:produits,nom',
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('produits', 'public');
        }
        $validated['disponibilite'] = $validated['stock'] > 0;
        $validated['slug'] = Str::slug($validated['nom']);

        Produit::create($validated);
        return redirect()->route('admin.produits.index')->with('success', 'Produit créé avec succès.');
    }

    public function edit(Produit $produit)
    {
        $categories = Category::orderBy('nom')->get();
        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:produits,nom,' . $produit->id,
            'description' => 'required|string',
            'prix' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }
            $validated['image'] = $request->file('image')->store('produits', 'public');
        }
        $validated['disponibilite'] = $validated['stock'] > 0;
        $validated['slug'] = Str::slug($validated['nom']);

        $produit->update($validated);
        return redirect()->route('admin.produits.index')->with('success', 'Produit mis à jour.');
    }

    public function destroy(Produit $produit)
    {
        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }
        $produit->delete();
        return redirect()->route('admin.produits.index')->with('success', 'Produit supprimé.');
    }

    // === GESTION DES CATÉGORIES (CRUD) ===

    public function categories(Request $request)
    {
        $query = Category::withCount('produits')->latest();
        if ($recherche = $request->input('recherche')) {
            $query->where('nom', 'like', "%{$recherche}%");
        }
        $categories = $query->paginate(10)->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategorie(Request $request)
    {
        $validated = $request->validate(['nom' => 'required|string|max:255|unique:categories,nom', 'description' => 'nullable|string']);
        $validated['slug'] = Str::slug($validated['nom']);
        Category::create($validated);
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie créée.');
    }

    public function updateCategorie(Request $request, Category $category)
    {
        $validated = $request->validate(['nom' => 'required|string|max:255|unique:categories,nom,' . $category->id, 'description' => 'nullable|string']);
        $validated['slug'] = Str::slug($validated['nom']);
        $category->update($validated);
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie mise à jour.');
    }

    public function supprimerCategorie(Category $category)
    {
        if ($category->produits()->exists()) {
            return back()->with('error', 'Impossible de supprimer, des produits sont associés.');
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Catégorie supprimée.');
    }

    // === GESTION DES COMMANDES ===

    public function commandes(Request $request)
    {
        $query = Commande::with('user')->latest();
        if ($statut = $request->input('statut')) {
            $query->where('statut', $statut);
        }
        if ($recherche = $request->input('recherche')) {
            $query->where(fn ($q) => $q->where('id', 'like', "%{$recherche}%")->orWhereHas('user', fn($subQ) => $subQ->where('name', 'like', "%{$recherche}%")));
        }
        $commandes = $query->paginate(10)->withQueryString();
        return view('admin.commandes.index', compact('commandes'));
    }

    public function detailCommande(Commande $commande)
    {
        $commande->load('user', 'articles.produit', 'paiement', 'facture');
        return view('admin.commandes.show', compact('commande'));
    }

    public function changerStatutCommande(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'statut' => 'required|in:confirmée,expédiée,livrée,annulée',
            'numero_suivi' => 'nullable|string|max:255',
        ]);
        if (in_array($commande->statut, ['livrée', 'annulée'])) {
            return back()->with('error', "Cette commande est déjà {$commande->statut}.");
        }

        $commande->update($validated);

         Mail::to($commande->user->email)->send(new NotificationMail('Mise à jour de votre commande', 'statut-commande', ['commande' => $commande]));

        return back()->with('success', 'Statut de la commande mis à jour.');
    }

    public function marquerPaye(Commande $commande)
    {
        if ($commande->paiement?->statut === 'payé') {
            return back()->with('info', 'Cette commande est déjà payée.');
        }
        $commande->paiement()->update(['statut' => 'payé', 'date_paiement' => now()]);
        return back()->with('success', 'Commande marquée comme payée.');
    }

    // === GESTION DES UTILISATEURS ===

    public function utilisateurs(Request $request)
    {
        $query = User::where('role', 'client')->latest();
        if ($recherche = $request->input('recherche')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$recherche}%")->orWhere('email', 'like', "%{$recherche}%"));
        }
        $utilisateurs = $query->paginate(10)->withQueryString();
        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    public function detailUtilisateur(User $user)
    {
        $user->load(['commandes' => fn($q) => $q->withCount('articles')->latest()->take(10)]);
        $totalCommandes = $user->commandes()->count();
        return view('admin.utilisateurs.show', compact('user', 'totalCommandes'));
    }

    /**
     * Fournit les données pour le graphique des ventes des 7 derniers jours.
     * Cette méthode sera appelée via une requête AJAX depuis la vue du dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function salesChartData()
    {
        // On récupère les ventes des 6 derniers jours + aujourd'hui
        $salesData = Commande::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(montant_total) as total')
        )
            ->where('statut', '!=', 'annulée') // On exclut les commandes annulées
            ->where('created_at', '>=', Carbon::now()->subDays(6)) // Filtre sur les 7 derniers jours
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get()
            ->keyBy('date'); // On utilise la date comme clé pour un accès facile

        // On prépare un tableau avec tous les jours des 7 derniers jours, initialisés à 0
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates[$date] = 0;
        }

        // On remplit le tableau avec les vraies données de ventes
        foreach ($salesData as $date => $data) {
            $dates[$date] = $data->total;
        }

        // On retourne les données au format JSON, prêtes pour Chart.js
        return response()->json([
            'labels' => $dates->keys()->map(function($date) {
                // Formatte les dates pour un affichage plus lisible (ex: "Jeu 25/07")
                return Carbon::parse($date)->translatedFormat('D d/m');
            }),
            'data' => $dates->values(),
        ]);
    }

    /**
     * Génère et télécharge la facture PDF pour une commande donnée.
     *
     * @param  \App\Models\Commande  $commande
     * @return \Illuminate\Http\Response
     */
    public function telechargerFacture(Commande $commande)
    {
        // On s'assure que toutes les données nécessaires sont chargées
        $commande->load('user', 'articles');

        // On passe les données à la vue Blade
        $pdf = Pdf::loadView('admin.factures.pdf', [
            'commande' => $commande
        ]);

        // On définit le nom du fichier qui sera téléchargé
        $nomFichier = 'facture-' . $commande->id . '-' . $commande->created_at->format('Y-m-d') . '.pdf';

        // On retourne le PDF pour qu'il soit téléchargé par le navigateur
        return $pdf->download($nomFichier);
    }
}
