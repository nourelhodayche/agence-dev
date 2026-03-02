<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #6b3ca7; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .field { margin-bottom: 10px; }
        .label { font-weight: bold; }
        .source-tag {
            display: inline-block;
            padding: 5px 10px;
            background-color: #f02c96;
            color: white;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Nouvelle demande de contact</h2>
        </div>
        <div class="content">
            <div class="source-tag">
                Source : {{ $data['source'] === 'homepage' ? 'Page d\'accueil' : 'Page Contact' }}
            </div>

            <div class="field">
                <span class="label">Nom:</span>
                <p>{{ $data['nom'] }}</p>
            </div>
            <div class="field">
                <span class="label">Prénom:</span>
                <p>{{ $data['prenom'] }}</p>
            </div>
            <div class="field">
                <span class="label">Email:</span>
                <p>{{ $data['email'] }}</p>
            </div>
            <div class="field">
                <span class="label">Téléphone:</span>
                <p>{{ $data['contact'] }}</p>
            </div>
            <div class="field">
                <span class="label">Message:</span>
                <p>{{ $data['message'] }}</p>
            </div>
        </div>
    </div>
</body>
</html> 