<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-g">
    <title>Mise à jour de votre commande</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .email-container { max-width: 600px; margin: auto; padding: 20px; background-color: #ffffff; border-radius: 8px; }
        .email-header { padding-bottom: 20px; border-bottom: 1px solid #dee2e6; text-align: center; }
        .email-header h1 { color: #0d6efd; margin: 0; }
        .email-body { padding: 20px 0; }
        .email-footer { padding-top: 20px; border-top: 1px solid #dee2e6; font-size: 0.9em; text-align: center; color: #6c757d; }
        .status-box { background-color: #e9ecef; border-left: 5px solid #0d6efd; padding: 15px; margin: 20px 0; font-size: 1.2em; text-align: center; }
    </style>
</head>
<body>
<div class="email-container">
    <div class="email-header">
        <h1>Mise à jour de votre commande</h1>
    </div>
    <div class="email-body">
        <p>Bonjour <strong>{{ $commande->user->name }}</strong>,</p>
        <p>Le statut de votre commande n°<strong>{{ $commande->id }}</strong> a été mis à jour.</p>

        <div class="status-box">
            Nouveau statut : <strong>{{ strtoupper(str_replace('_', ' ', $commande->statut)) }}</strong>
        </div>

        @if($commande->statut === 'expédiée')
            <p>Votre colis est maintenant en route !</p>
            @if($commande->numero_suivi)
                <p>Vous pouvez suivre son acheminement avec le numéro de suivi : <strong>{{ $commande->numero_suivi }}</strong></p>
            @endif
        @elseif($commande->statut === 'livrée')
            <p>Nous avons la confirmation que votre commande a été livrée. Nous espérons que vos articles vous plaisent !</p>
        @elseif($commande->statut === 'annulée')
            <p>Votre commande a été annulée. Si vous avez des questions, n'hésitez pas à contacter notre service client.</p>
        @endif

        <p>Vous pouvez consulter tous les détails de votre commande à tout moment dans votre <a href="{{ route('client.profil.historique') }}">espace client</a>.</p>
    </div>
    <div class="email-footer">
        <p>Cordialement,<br>L'équipe de {{ config('app.name') }}</p>
    </div>
</div>
</body>
</html>
