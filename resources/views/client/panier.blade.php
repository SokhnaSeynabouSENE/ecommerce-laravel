@extends('layouts.app')

@section('title', 'Votre Panier')

@section('content')
    <div class="container">
        <h1 class="mb-4">Votre Panier</h1>

        @if(!empty($panier))
            {{-- Formulaire pour mettre à jour les quantités de tous les produits en une seule fois --}}
            <form action="{{ route('client.panier.modifier') }}" method="POST">
                @csrf
                @method('PATCH') {{-- Important pour utiliser la route PATCH/PUT --}}

                <div class="card">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th scope="col" class="ps-4">Produit</th>
                                <th scope="col">Prix</th>
                                <th scope="col" style="width: 120px;">Quantité</th>
                                <th scope="col" class="text-end">Total</th>
                                <th scope="col" class="text-center">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($panier as $id => $details)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $details['image'] ? asset('storage/' . $details['image']) : 'https://via.placeholder.com/80' }}" alt="{{ $details['nom'] }}" class="img-fluid rounded" style="width: 80px; height: 80px; object-fit: cover;">
                                            <div class="ms-3">
                                                <h6 class="mb-0">{{ $details['nom'] }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ number_format($details['prix'], 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <input type="number" name="quantites[{{ $id }}]" class="form-control form-control-sm text-center" value="{{ $details['quantite'] }}" min="0">
                                    </td>
                                    <td class="text-end fw-bold">
                                        {{ number_format($details['prix'] * $details['quantite'], 0, ',', ' ') }} FCFA
                                    </td>
                                    <td class="text-center">
                                        {{-- Bouton pour supprimer un article (utilise un formulaire séparé) --}}
                                        <a href="#" class="text-danger" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $id }}').submit();" title="Supprimer">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('client.catalogue') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Continuer mes achats
                    </a>
                    <button type="submit" class="btn btn-info">
                        <i class="bi bi-arrow-clockwise"></i> Mettre à jour le panier
                    </button>
                </div>
            </form>

            {{-- Formulaires de suppression (cachés) --}}
            @foreach($panier as $id => $details)
                <form id="delete-form-{{ $id }}" action="{{ route('client.panier.supprimer', $id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach

            <hr class="my-4">

            {{-- Section du total et validation --}}
            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-3">Total du Panier</h4>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Sous-total
                                    <span>{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                                    TOTAL
                                    <strong class="fs-5">{{ number_format($total, 0, ',', ' ') }} FCFA</strong>
                                </li>
                            </ul>
                            <div class="d-grid mt-3">
                                <a href="{{ route('client.commande.passer') }}" class="btn btn-primary btn-lg">
                                    Passer la commande <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        @else
            <div class="alert alert-info text-center">
                <h4 class="alert-heading">Votre panier est vide !</h4>
                <p>Parcourez notre catalogue pour trouver des produits qui vous plaisent.</p>
                <hr>
                <a href="{{ route('client.catalogue') }}" class="btn btn-primary">Découvrir les produits</a>
            </div>
        @endif
    </div>
@endsection
