<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
// Pensez à décommenter ces lignes quand vous configurerez Mailtrap
use App\Mail\NotificationMail;
use Illuminate\Support\Facades\Mail;

class ClientController extends Controller
{
    // === NAVIGATION & CATALOGUE ===

    public function accueil()
    {
        $produitsRecents = Produit::where('disponibilite', true)->latest()->take(8)->get();
        $categories = Category::has('produits')->orderBy('nom')->get();
        return view('client.accueil', compact('produitsRecents', 'categories'));
    }

    public function catalogue(Request $request)
    {
        $produits = $this->_rechercheProduits($request)->paginate(12)->withQueryString();
        $categories = Category::has('produits')->orderBy('nom')->get();
        return view('client.catalogue', compact('produits', 'categories', 'request'));
    }

    public function detailProduit(Produit $produit)
    {
        if (!$produit->disponibilite) {
            return redirect()->route('client.accueil')->with('info', 'Ce produit est actuellement indisponible.');
        }
        $produitsSimilaires = Produit::where('category_id', $produit->category_id)
            ->where('id', '!=', $produit->id)
            ->where('disponibilite', true)
            ->inRandomOrder()
            ->take(4)
            ->get();
        return view('client.produit-detail', compact('produit', 'produitsSimilaires'));
    }

    // === GESTION DU PANIER (SESSION) ===

    public function afficherPanier()
    {
        $panier = Session::get('panier', []);
        $total = collect($panier)->sum(fn($item) => $item['prix'] * $item['quantite']);
        return view('client.panier', compact('panier', 'total'));
    }

    public function ajouterAuPanier(Request $request, Produit $produit)
    {
        $request->validate(['quantite' => 'required|integer|min:1']);

        if (!$produit->disponibilite || $produit->stock < $request->quantite) {
            return back()->with('error', 'Le stock est insuffisant pour la quantité demandée.');
        }

        $panier = Session::get('panier', []);
        $id = $produit->id;
        $nouvelleQuantite = ($panier[$id]['quantite'] ?? 0) + $request->quantite;

        if ($produit->stock < $nouvelleQuantite) {
            return back()->with('error', 'Le stock est insuffisant pour ajouter cette quantité au panier.');
        }

        $panier[$id] = [
            'produit_id' => $id,
            'nom' => $produit->nom,
            'prix' => $produit->prix,
            'image' => $produit->image,
            'quantite' => $nouvelleQuantite,
        ];

        Session::put('panier', $panier);
        return redirect()->route('client.panier.afficher')->with('success', 'Produit ajouté au panier !');
    }

    public function modifierPanier(Request $request)
    {
        $request->validate(['quantites' => 'required|array', 'quantites.*' => 'integer|min:0']);
        $panier = Session::get('panier', []);

        foreach ($request->quantites as $id => $quantite) {
            if (isset($panier[$id])) {
                $produit = Produit::find($id);
                if ($produit && $produit->stock < $quantite) {
                    return back()->with('error', "Stock insuffisant pour '{$produit->nom}'. Max: {$produit->stock}.");
                }

                if ($quantite > 0) {
                    $panier[$id]['quantite'] = $quantite;
                } else {
                    unset($panier[$id]);
                }
            }
        }
        Session::put('panier', $panier);
        return back()->with('success', 'Panier mis à jour.');
    }

    public function supprimerDuPanier($id)
    {
        $panier = Session::get('panier', []);
        unset($panier[$id]);
        Session::put('panier', $panier);
        return back()->with('success', 'Produit retiré du panier.');
    }

    // === PROCESSUS DE COMMANDE ===

    public function passerCommande()
    {
        if (empty(Session::get('panier', []))) {
            return redirect()->route('client.accueil');
        }
        $total = collect(Session::get('panier'))->sum(fn($item) => $item['prix'] * $item['quantite']);
        return view('client.checkout', compact('total'));
    }

    public function confirmerCommande(Request $request)
    {
        $request->validate([
            'adresse_livraison' => 'required|string|max:500',
            'methode_paiement' => 'required|in:en_ligne,a_la_livraison',
        ]);

        $panier = Session::get('panier');
        if (empty($panier)) {
            return redirect()->route('client.accueil')->with('error', 'Votre panier est vide.');
        }

        try {
            return DB::transaction(function () use ($request, $panier) {
                $montant_total = 0;
                foreach ($panier as $item) {
                    $produit = Produit::lockForUpdate()->find($item['produit_id']);
                    if (!$produit || $produit->stock < $item['quantite']) {
                        throw new \Exception("Le stock pour le produit '{$item['nom']}' est devenu insuffisant.");
                    }
                    $montant_total += $item['prix'] * $item['quantite'];
                }

                $commande = Commande::create([
                    'user_id' => Auth::id(),
                    'montant_total' => $montant_total,
                    'adresse_livraison' => $request->adresse_livraison,
                    'methode_paiement' => $request->methode_paiement,
                    'statut' => 'confirmée',
                ]);

                foreach ($panier as $item) {
                    $commande->articles()->create([
                        'produit_id' => $item['produit_id'],
                        'nom_produit' => $item['nom'],
                        'quantite' => $item['quantite'],
                        'prix_unitaire' => $item['prix'],
                    ]);
                    Produit::find($item['produit_id'])->decrement('stock', $item['quantite']);
                }

                $commande->paiement()->create([
                    'montant' => $montant_total,
                    'statut' => $request->methode_paiement === 'a_la_livraison' ? 'non_payé' : 'en_attente',
                    'methode' => $request->methode_paiement === 'a_la_livraison' ? 'Espèces' : 'En ligne',
                ]);
                Session::forget('panier');

                 Mail::to(Auth::user()->email)->send(new NotificationMail('Confirmation de votre commande', 'confirmation-commande', ['commande' => $commande]));

                return redirect()->route('client.commande.succes', $commande->id);
            });
        } catch (\Exception $e) {
            return redirect()->route('client.panier.afficher')->with('error', $e->getMessage());
        }
    }

    public function commandeSucces(Commande $commande)
    {
        if ($commande->user_id !== Auth::id()) {
            abort(403);
        }
        return view('client.commande-succes', compact('commande'));
    }

    // === GESTION DU PROFIL CLIENT ===

    public function profil()
    {
        return view('client.profil.index', ['user' => Auth::user()]);
    }

    public function modifierProfil(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
        ]);
        $user->update($validated);
        return back()->with('success_profile', 'Informations personnelles mises à jour.');
    }

    public function changerMotDePasse(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);
        $request->user()->update(['password' => Hash::make($validated['password'])]);
        return back()->with('success_password', 'Mot de passe modifié avec succès.');
    }

    public function historique()
    {
        $commandes = Auth::user()->commandes()->latest()->paginate(10);
        return view('client.profil.historique', compact('commandes'));
    }

    public function detailCommandeClient(Commande $commande)
    {
        if ($commande->user_id !== Auth::id()) {
            abort(403);
        }
        $commande->load('articles.produit', 'paiement', 'facture');
        return view('client.profil.commande-detail', compact('commande'));
    }

    // === LOGIQUE DE RECHERCHE CENTRALISÉE ===

    private function _rechercheProduits(Request $request): \Illuminate\Database\Eloquent\Builder
    {
        $query = Produit::where('disponibilite', true);

        if ($recherche = $request->input('recherche')) {
            $query->where(fn ($q) => $q->where('nom', 'like', "%{$recherche}%")->orWhere('description', 'like', "%{$recherche}%"));
        }
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }
        if ($prixMin = $request->input('prix_min')) {
            $query->where('prix', '>=', $prixMin);
        }
        if ($prixMax = $request->input('prix_max')) {
            $query->where('prix', '<=', $prixMax);
        }

        $sort = $request->input('sort', 'recent');
        match ($sort) {
            'prix_asc' => $query->orderBy('prix', 'asc'),
            'prix_desc' => $query->orderBy('prix', 'desc'),
            'nom_asc' => $query->orderBy('nom', 'asc'),
            'nom_desc' => $query->orderBy('nom', 'desc'),
            default => $query->latest(),
        };

        return $query;
    }
}
