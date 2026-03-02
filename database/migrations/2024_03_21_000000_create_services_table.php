<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('icon')->nullable();
            $table->string('redirect_route');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Insérer les services existants
        DB::table('services')->insert([
            [
                'title' => 'Création de site web',
                'description' => "* Création de site vitrine, e-commerce ou blog\n* Design moderne et responsive (mobile,tablette)\n* Achat du nom de domaine et hébergement inclus\n* Intégration des pages essentielles :accueil,services,contact\n* Optimisation SEO\n* Sécurité(certificat SSL, protection contre les attaques)\n* Formation pour gérer le site en autonomie\n* Support technique après livraison",
                'redirect_route' => 'service',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Google Ads',
                'description' => "*Analyse des objectifs marketing et audit des besoins\n*Recherche approfondie des mots-clés les plus pertinents\n*Création et rédaction des annonces attractives\n*Paramétrage des campagnes (recherche, display, shopping)\n*Suivi des conversions et optimisation continue\n*Gestion du budget publicitaire pour un maximum de ROI\n*Conseils stratégiques pour améliorer les résultats",
                'redirect_route' => 'serviceOne',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Meta Ads',
                'description' => "*Mise en place d'une stratégie publicitaire sur mesure\n*Création des visuels (images, carrousels, vidéos courtes)\n*Rédaction des textes et des accroches percutantes\n*Ciblage précis : sexe, âge, centres d'intérêt, zones géographiques\n*Installation du pixel Facebook pour le suivi des conversions\n*Rapport des résultats et recommandations mensuelles\n*Gestion de l'engagement (réponses aux commentaires)",
                'redirect_route' => 'serviceTwo',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Community Management',
                'description' => "*Analyse des objectifs marketing et audit des besoins\n*Diagnostic et audit des réseaux sociaux existants\n*Élaboration d'un calendrier éditorial mensuel\n*Création des publications (images, vidéos, stories, reels)\n*Gestion quotidienne des réseaux sociaux (Facebook, Instagram, LinkedIn, etc.)\n*Modération et interaction avec la communauté\n*Organisation de jeux concours et campagnes d'engagement\n*Analyse des statistiques et reporting mensuel\n*Conseil stratégique pour améliorer l'image de marque",
                'redirect_route' => 'serviceThree',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Rebranding & Identité Visuelle',
                'description' => "* Analyse des objectifs de marque et positionnement du client\n* Étude concurrentielle et audit de l'identité actuelle\n* Conception ou refonte du logo (adapté aux supports print et web)\n* Définition d'une palette de couleurs harmonieuse\n* Sélection typographique (titres, textes, accent)\n* Création d'une charte graphique professionnelle\n* Déclinaisons visuelles pour les réseaux sociaux\n* Création de templates visuels\n* Conseil en stratégie visuelle",
                'redirect_route' => 'serviceFour',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Maintenance & Support Technique',
                'description' => "* Surveillance continue de la performance du site web\n* Mises à jour régulières des CMS, plugins et thèmes\n* Sauvegardes automatiques du site\n* Détection et correction des failles de sécurité\n* Optimisation de la vitesse du site\n* Support technique par mail, WhatsApp ou ticket\n* Intervention en cas de bug ou d'anomalie\n* Recommandations techniques pour améliorer les performances",
                'redirect_route' => 'serviceDetails',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
};