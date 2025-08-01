@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Section des cartes de statistiques (votre code est déjà correct) --}}
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-currency-bitcoin me-2"></i> Chiffre d'Affaires</h5>
                    <p class="card-text fs-4 fw-bold">{{ number_format($chiffreAffaires, 0, ',', ' ') }} FCFA</p>
                    <small>Basé sur les commandes livrées et payées.</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-receipt me-2"></i> Commandes</h5>
                    <p class="card-text fs-4 fw-bold">{{ $totalCommandes }}</p>
                    <small>{{ $commandesEnAttente }} en attente/confirmées.</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people me-2"></i> Clients</h5>
                    <p class="card-text fs-4 fw-bold">{{ $totalClients }}</p>
                    <small>Nombre total de clients inscrits.</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card text-white bg-secondary">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-box-seam me-2"></i> Produits Populaires</h5>
                    @if($produitsPopulaires->isNotEmpty())
                        <p class="card-text fs-4 fw-bold">{{ Str::limit($produitsPopulaires->first()->nom_produit, 15) }}</p>
                        <small>Avec {{ $produitsPopulaires->first()->total_ventes }} ventes.</small>
                    @else
                        <p class="card-text fs-4 fw-bold">-</p>
                        <small>Aucune vente enregistrée.</small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Section du graphique des ventes --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    Ventes des 7 derniers jours
                </div>
                <div class="card-body">
                    {{-- Le 'canvas' est l'élément HTML où le graphique sera dessiné.
                         On enlève le style="display: none;" pour qu'il soit visible. --}}
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection


{{-- ==================================================================== --}}
{{-- = ON AJOUTE LE BLOC JAVASCRIPT POUR FAIRE FONCTIONNER LE GRAPHIQUE = --}}
{{-- ==================================================================== --}}
@push('scripts')
    {{-- 1. On inclut la bibliothèque Chart.js depuis un CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // On attend que le DOM soit entièrement chargé pour exécuter le script
        document.addEventListener('DOMContentLoaded', function () {

            // On récupère l'élément canvas
            const ctx = document.getElementById('salesChart').getContext('2d');

            // On fait un appel AJAX (fetch) à notre route pour obtenir les données
            // La route 'admin.dashboard.sales_chart_data' doit exister dans routes/web.php
            fetch("{{ route('admin.dashboard.sales_chart_data') }}")
                .then(response => {
                    if (!response.ok) {
                        throw new Error('La réponse du réseau n\'était pas OK');
                    }
                    return response.json();
                })
                .then(data => {
                    // Une fois les données reçues, on crée le graphique
                    new Chart(ctx, {
                        type: 'line', // Type de graphique : ligne
                        data: {
                            labels: data.labels, // Les jours (ex: "Lun 22/07", "Mar 23/07")
                            datasets: [{
                                label: 'Chiffre d\'affaires (FCFA)',
                                data: data.data, // Les montants des ventes
                                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 2,
                                tension: 0.3, // Pour des courbes légèrement arrondies
                                fill: true,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false, // Permet de mieux gérer la hauteur
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        // Callback pour formater les montants sur l'axe Y
                                        callback: function(value) {
                                            // Utilise l'API Intl pour formater le nombre pour la locale française
                                            return new Intl.NumberFormat('fr-FR').format(value) + ' FCFA';
                                        }
                                    }
                                }
                            },
                            plugins: {
                                tooltip: {
                                    callbacks: {
                                        // Callback pour formater les montants dans la bulle d'aide (tooltip)
                                        label: function(context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            if (context.parsed.y !== null) {
                                                label += new Intl.NumberFormat('fr-FR').format(context.parsed.y) + ' FCFA';
                                            }
                                            return label;
                                        }
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Erreur lors du chargement des données du graphique:', error);
                    // On peut afficher un message d'erreur à l'utilisateur si besoin
                    const chartContainer = document.getElementById('salesChart').parentElement;
                    chartContainer.innerHTML = '<p class="text-danger text-center">Impossible de charger le graphique des ventes.</p>';
                });
        });
    </script>
@endpush
