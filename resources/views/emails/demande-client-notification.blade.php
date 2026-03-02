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
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 5px;
        }
        .field {
            margin-bottom: 15px;
        }
        .field label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        .field p {
            margin: 0;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Nouvelle demande de service</h2>
        </div>
        <div class="content">
            <div class="field">
                <label>Service demandé :</label>
                <p>{{ $serviceRequest->service }}</p>
            </div>

            <div class="field">
                <label>Pack choisi :</label>
                <p>{{ $serviceRequest->pack }}</p>
            </div>

            <div class="field">
                <label>Nom :</label>
                <p>{{ $serviceRequest->nom }}</p>
            </div>

            <div class="field">
                <label>Prénom :</label>
                <p>{{ $serviceRequest->prenom }}</p>
            </div>

            <div class="field">
                <label>Email :</label>
                <p>{{ $serviceRequest->email }}</p>
            </div>

            <div class="field">
                <label>Téléphone :</label>
                <p>{{ $serviceRequest->contact }}</p>
            </div>

            @if($serviceRequest->message)
            <div class="field">
                <label>Message :</label>
                <p>{{ $serviceRequest->message }}</p>
            </div>
            @endif
        </div>
    </div>
</body>
</html> 