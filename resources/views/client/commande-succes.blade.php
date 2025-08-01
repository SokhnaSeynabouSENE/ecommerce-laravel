@extends('layouts.app')

@section('title', 'Commande confirmée !')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card text-center shadow-sm">
                    <div class="card-body py-5">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                        <h1 class="card-title mt-3">Merci pour votre commande !</h1>
                        <p class="card-text lead">
                            Votre commande n°<strong class="text-primary">{{ $commande->id }}</strong> a été enregistrée avec succès.
                        </p>
                        <p>
                            Un email de confirmation vient de vous être envoyé à l'adresse <strong>{{ $commande->user->email }}</strong>.
                            Vous recevrez une nouvelle notification dès que votre commande sera expédiée.
                        </p>
                        <hr class="my-4">
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('client.profil.historique') }}" class="btn btn-outline-primary">Voir mes commandes</a>
                            <a href="{{ route('client.accueil') }}" class="btn btn-primary">Retour à l'accueil</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
