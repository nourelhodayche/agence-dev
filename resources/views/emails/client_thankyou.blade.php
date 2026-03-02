<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background-color: #f8f9fa; padding: 20px; text-align: center; border-bottom: 3px solid #007bff; }
        .content { padding: 20px; }
        .label { font-weight: bold; color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Merci pour votre demande</h2>
        </div>
        <div class="content">
            <p>Bonjour {{ $data['prenom'] }},</p>
            <p>Nous avons bien reçu votre demande concernant le service <strong>{{ $data['service'] }}</strong> avec le pack <strong>{{ $data['pack'] }}</strong>.</p>
            <p>Nous reviendrons vers vous rapidement.</p>
            @if(!empty($data['message']))
                <p><span class="label">Votre message :</span></p>
                <p>{{ $data['message'] }}</p>
            @endif
            <p>Cordialement,<br>L'équipe DevCreativ</p>
        </div>
    </div>
</body>
</html>
