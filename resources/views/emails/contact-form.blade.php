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
            background-color: #6b3ca7;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
        }
        .source-tag {
            display: inline-block;
            padding: 5px 10px;
            background-color: #f02c96;
            color: white;
            border-radius: 3px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .field {
            margin-bottom: 15px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 10px;
        }
        .field:last-child {
            border-bottom: none;
        }
        .field label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #6b3ca7;
        }
        .field p {
            margin: 0;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 3px;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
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
                Source : {{ $source === 'contact' ? 'Page Contact' : 'Page d\'accueil' }}
            </div>

            <div class="field">
                <label>Nom :</label>
                <p>{{ $data['nom'] }}</p>
            </div>

            <div class="field">
                <label>Prénom :</label>
                <p>{{ $data['prenom'] }}</p>
            </div>

            <div class="field">
                <label>Email :</label>
                <p>{{ $data['email'] }}</p>
            </div>

            <div class="field">
                <label>Téléphone :</label>
                <p>{{ $data['contact'] }}</p>
            </div>

            <div class="field">
                <label>Message :</label>
                <p>{{ $data['message'] }}</p>
            </div>
        </div>
        <div class="footer">
            <p>Cette demande a été automatiquement enregistrée dans votre tableau de bord administrateur.</p>
            <p>© {{ date('Y') }} DevCreativ. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html> 