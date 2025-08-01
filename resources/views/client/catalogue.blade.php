@extends('layouts.app')

@section('title', 'Catalogue des Produits')

@section('content')
    <div class="container">
        <div class="row">
            {{-- Colonne des filtres --}}
            <aside class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="bi bi-funnel"></i> Filtres</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('client.catalogue') }}" method="GET">

                            {{-- Filtre par mot-clé --}}
                            <div class="mb-3">
                                <label for="recherche" class="form-label">Recherche</label>
                                <input type="text" name="recherche" id="recherche" class="form-control" placeholder="Nom du produit..." value="{{ $request->input('recherche') }}">
                            </div>

                            {{-- Filtre par catégorie --}}
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Catégorie</label>
                                <select name="category_id" id="category_id" class="form-select">
                                    <option value="">Toutes les catégories</option>
                                    @foreach($categories as $categorie)
                                        <option value="{{ $categorie->id }}" {{ $request->input('category_id') == $categorie->id ? 'selected' : '' }}>
                                            {{ $categorie->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtre par prix --}}
                            <div class="mb-3">
                                <label class="form-label">Fourchette de prix</label>
                                <div class="input-group">
                                    <input type="number" name="prix_min" class="form-control" placeholder="Min" value="{{ $request->input('prix_min') }}">
                                    <span class="input-group-text">-</span>
                                    <input type="number" name="prix_max" class="form-control" placeholder="Max" value="{{ $request->input('prix_max') }}">
                                </div>
                            </div>

                            {{-- Filtre de tri --}}
                            <div class="mb-3">
                                <label for="sort" class="form-label">Trier par</label>
                                <select name="sort" id="sort" class="form-select">
                                    <option value="recent" {{ $request->input('sort', 'recent') == 'recent' ? 'selected' : '' }}>Le plus récent</option>
                                    <option value="prix_asc" {{ $request->input('sort') == 'prix_asc' ? 'selected' : '' }}>Prix croissant</option>
                                    <option value="prix_desc" {{ $request->input('sort') == 'prix_desc' ? 'selected' : '' }}>Prix décroissant</option>
                                    <option value="nom_asc" {{ $request->input('sort') == 'nom_asc' ? 'selected' : '' }}>Nom (A-Z)</option>
                                    <option value="nom_desc" {{ $request->input('sort') == 'nom_desc' ? 'selected' : '' }}>Nom (Z-A)</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Appliquer</button>
                                <a href="{{ route('client.catalogue') }}" class="btn btn-secondary">Réinitialiser</a>
                            </div>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- Colonne principale des produits --}}
            <main class="col-md-9">
                <h1 class="mb-4">Notre Catalogue</h1>
                @if($produits->isNotEmpty())
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                        @foreach ($produits as $produit)
                            <div class="col">
                                @include('partials.product-card', ['produit' => $produit])
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $produits->links() }}
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        Aucun produit ne correspond à vos critères de recherche.
                    </div>
                @endif
            </main>
        </div>
    </div>
@endsection
