{{--
    Ce composant attend une variable `$produit` pour fonctionner.
    Exemple d'utilisation : @include('partials.product-card', ['produit' => $unProduit])
--}}
<div class="card h-100 shadow-sm">
    <a href="{{ route('client.produit.detail', $produit->slug) }}">
        <img src="{{ $produit->image ? asset('storage/' . $produit->image) : 'https://via.placeholder.com/300x200' }}" class="card-img-top" alt="{{ $produit->nom }}">
    </a>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title">
            <a href="{{ route('client.produit.detail', $produit->slug) }}" class="text-decoration-none text-dark">{{ $produit->nom }}</a>
        </h5>

        <p class="card-text text-muted small">
            {{ Str::limit($produit->description, 70) }}
        </p>

        <div class="mt-auto">
            <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold fs-5">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                {{-- Formulaire pour ajouter au panier --}}
                <form action="{{ route('client.panier.ajouter', $produit->id) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="quantite" value="1">
                    <button type="submit" class="btn btn-primary btn-sm" @if($produit->stock <= 0) disabled @endif>
                        <i class="bi bi-cart-plus"></i>
                    </button>
                </form>
            </div>
            @if($produit->stock <= 0)
                <small class="text-danger d-block text-end mt-1">Rupture de stock</small>
            @endif
        </div>
    </div>
</div>
