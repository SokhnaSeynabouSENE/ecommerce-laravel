@extends('layouts.app')

@section('title', 'Validation de la commande')

@section('content')
    <div class="container">
        <h1 class="text-center mb-5">Finaliser ma commande</h1>

        <div class="row">
            {{-- Colonne de gauche : Formulaire de livraison et paiement --}}
            <div class="col-lg-7">
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h4 class="mb-0">Informations de livraison</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('client.commande.confirmer') }}" method="POST" id="checkout-form">
                            @csrf

                            {{-- Affichage des erreurs de validation --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Adresse de livraison --}}
                            <div class="mb-3">
                                <label for="adresse_livraison" class="form-label">Adresse de livraison complète</label>
                                <textarea name="adresse_livraison" id="adresse_livraison" class="form-control" rows="4" required placeholder="Ex: 123 Rue de l'Exemple, 75001 Paris, France">{{ old('adresse_livraison', Auth::user()->adresse) }}</textarea>
                                <small class="form-text text-muted">Veuillez inclure la rue, la ville, le code postal et le pays.</small>
                            </div>

                            <hr class="my-4">

                            {{-- Choix du mode de paiement --}}
                            <h5 class="mb-3">Méthode de paiement</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="methode_paiement" id="paiement-livraison" value="a_la_livraison" checked>
                                <label class="form-check-label" for="paiement-livraison">
                                    Paiement à la livraison
                                    <small class="d-block text-muted">Payez en espèces ou par carte directement au livreur.</small>
                                </label>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" name="methode_paiement" id="paiement-ligne" value="en_ligne" disabled>
                                <label class="form-check-label" for="paiement-ligne">
                                    Paiement en ligne (Carte, PayPal...)
                                    <small class="d-block text-muted">Bientôt disponible.</small>
                                </label>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Colonne de droite : Récapitulatif de la commande --}}
            <div class="col-lg-5">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-header">
                        <h4 class="mb-0">Récapitulatif de la commande</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            @php $panier = session('panier'); @endphp
                            @foreach($panier as $id => $details)
                                <li class="list-group-item d-flex justify-content-between lh-sm">
                                    <div>
                                        <h6 class="my-0">{{ $details['nom'] }}</h6>
                                        <small class="text-muted">Quantité: {{ $details['quantite'] }}</small>
                                    </div>
                                    <span class="text-muted">{{ number_format($details['prix'] * $details['quantite'], 0, ',', ' ') }} FCFA</span>
                                </li>
                            @endforeach
                            <li class="list-group-item d-flex justify-content-between bg-light">
                                <span class="fw-bold">Total (TTC)</span>
                                <strong class="fs-5">{{ number_format($total, 0, ',', ' ') }} FCFA</strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-0 p-3">
                        <div class="d-grid">
                            {{-- Ce bouton soumet le formulaire de l'autre colonne --}}
                            <button type="submit" form="checkout-form" class="btn btn-primary btn-lg">
                                Confirmer et Payer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
