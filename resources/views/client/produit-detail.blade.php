@extends('layouts.app')

@section('title', $produit->nom)

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    {{-- Colonne Image --}}
                    <div class="col-md-6">
                        <img src="{{ $produit->image ? asset('storage/' . $produit->image) : 'https://via.placeholder.com/500x350' }}" alt="{{ $produit->nom }}" class="img-fluid rounded">
                    </div>

                    {{-- Colonne Informations et Achat --}}
                    <div class="col-md-6">
                        <h1 class="mb-3">{{ $produit->nom }}</h1>

                        {{-- Catégorie --}}
                        <p class="text-muted">Catégorie :
                            <a href="{{ route('client.catalogue', ['category_id' => $produit->category->id]) }}">{{ $produit->category->nom }}</a>
                        </p>

                        {{-- Prix --}}
                        <p class="display-6 fw-bold mb-3">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>

                        {{-- Description --}}
                        <p class="mb-4">{{ $produit->description }}</p>

                        {{-- Disponibilité / Stock --}}
                        @if($produit->stock > 0)
                            <span class="badge bg-success mb-3">En stock ({{ $produit->stock }} disponibles)</span>
                        @else
                            <span class="badge bg-danger mb-3">Rupture de stock</span>
                        @endif

                        {{-- Formulaire d'ajout au panier --}}
                        <form action="{{ route('client.panier.ajouter', $produit->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="quantite" class="form-label">Quantité :</label>
                                    <input type="number" name="quantite" id="quantite" class="form-control" value="1" min="1" max="{{ $produit->stock }}" @if($produit->stock <= 0) disabled @endif>
                                </div>
                                <div class="col-md-8 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100" @if($produit->stock <= 0) disabled @endif>
                                        <i class="bi bi-cart-plus-fill"></i> Ajouter au panier
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section Produits Similaires --}}
        @if($produitsSimilaires->isNotEmpty())
            <hr class="my-5">
            <section>
                <h2 class="mb-4">Vous pourriez aussi aimer</h2>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    @foreach ($produitsSimilaires as $similaire)
                        <div class="col">
                            @include('partials.product-card', ['produit' => $similaire])
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
