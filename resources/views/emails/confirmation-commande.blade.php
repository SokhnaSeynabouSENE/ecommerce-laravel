<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de votre commande</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f8f9fa; margin: 0; padding: 0; }
        .email-container { max-width: 600px; margin: 40px auto; padding: 20px; background-color: #ffffff; border: 1px solid #dee2e6; border-radius: 5px; }
        .email-header { padding-bottom: 20px; border-bottom: 1px solid #dee2e6; text-align: center; }
        .email-header h1 { color: #0d6efd; margin: 0; }
        .email-body { padding: 20px 0; }
        .email-footer { padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 0.9em; text-align: center; color: #6c757d; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        th { background-color: #f8f9fa; }
        .total-row td { font-weight: bold; }
    </style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        <h1>Merci pour votre commande !</h1>
    </div>

    <div class="email-body">
        <p>Bonjour <strong>{{ $commande->user->name }}</strong>,</p>
        <p>Votre commande n°{{ $commande->id }} a bien été enregistrée et est en cours de préparation. Voici un récapitulatif :</p>

        <h3>Détails de la commande</h3>
        <ul>
            <li><strong>Date :</strong> {{ $commande->created_at->format('d/m/Y H:i') }}</li>
            <li><strong>Adresse de livraison :</strong> {{ $commande->adresse_livraison }}</li>
            <li><strong>Méthode de paiement :</strong> {{ ucwords(str_replace('_', ' ', $commande->methode_paiement)) }}</li>
        </ul>

        <h3>Articles commandés</h3>
        <table>
            <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody>
            @foreach($commande->articles as $article)
                <tr>
                    <td>{{ $article->nom_produit }}</td>
                    <td>{{ $article->quantite }}</td>
                    <td>{{ number_format($article->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                    <td>{{ number_format($article->prix_unitaire * $article->quantite, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">Montant Total :</td>
                <td>{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</td>
            </tr>
            </tbody>
        </table>

        <p>Nous vous enverrons une nouvelle notification dès que votre commande sera expédiée.</p>
    </div>

    <div class="email-footer">
        <p>Cordialement,<br>L'équipe de {{ config('app.name') }}</p>
    </div>
</div>
</body>
</html>
