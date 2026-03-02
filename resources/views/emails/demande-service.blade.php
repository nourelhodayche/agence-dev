<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-bottom: 3px solid #007bff;
        }
        .content {
            padding: 20px;
        }
        .info-block {
            margin-bottom: 15px;
        }
        .label {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Nouvelle Demande de Service</h2>
        </div>
        
        <div class="content">
            <p>Une nouvelle demande de service a été soumise sur DevCreativv.</p>
            
            <div class="info-block">
                <p><span class="label">Service :</span> {{ $data['service'] }}</p>
                <p><span class="label">Pack :</span> {{ $data['pack'] }}</p>
            </div>
            
            <div class="info-block">
                <p><span class="label">Informations du client :</span></p>
                <p>Nom : {{ $data['nom'] }}</p>
                <p>Prénom : {{ $data['prenom'] }}</p>
                <p>Email : {{ $data['email'] }}</p>
                <p>Contact : {{ $data['contact'] }}</p>
            </div>
            
            @if(isset($data['message']) && !empty($data['message']))
            <div class="info-block">
                <p><span class="label">Message :</span></p>
                <p>{{ $data['message'] }}</p>
            </div>
            @endif
            
            <p style="margin-top: 30px;">
                Vous pouvez consulter cette demande dans votre tableau de bord administrateur.
            </p>
        </div>
    </div>
</body>
</html> 