@extends('layouts.app')

@section('title', 'Accueil - Votre Boutique en Ligne')

@section('content')

    {{-- Section Bannière / Héros --}}
    <div class="container-fluid bg-primary text-white text-center py-5 mb-5">
        <div class="container">
            <h1 class="display-4 fw-bold">Bienvenue sur {{ config('app.name', 'E-Shop') }}</h1>
            <p class="lead">Découvrez nos nouveautés et offres exceptionnelles.</p>
            <a href="{{ route('client.catalogue') }}" class="btn btn-light btn-lg">Voir le catalogue</a>
        </div>
    </div>

    <div class="container">
        {{-- Section des Catégories --}}
        @if($categories->isNotEmpty())
            <section class="mb-5">
                <h2 class="text-center mb-4">Nos Catégories</h2>
                <div class="row text-center">
                    @foreach($categories->take(4) as $categorie) {{-- On affiche 4 catégories max --}}
                    <div class="col-md-3 col-6 mb-3">
                        <a href="{{ route('client.catalogue', ['category_id' => $categorie->id]) }}" class="text-decoration-none text-dark">
                            <div class="card shadow-sm h-100">
                                <div class="card-body d-flex align-items-center justify-content-center">
                                    <h5 class="card-title mb-0">{{ $categorie->nom }}</h5>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Section des Produits Récents --}}
        <section>
            <h2 class="text-center mb-4">Nouveautés</h2>
            @if($produitsRecents->isNotEmpty())
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    @foreach ($produitsRecents as $produit)
                        <div class="col">
                            {{-- On inclut notre "carte produit" réutilisable --}}
                            @include('partials.product-card', ['produit' => $produit])
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-muted">Aucun produit à afficher pour le moment.</p>
            @endif
        </section>
    </div>

@endsection
