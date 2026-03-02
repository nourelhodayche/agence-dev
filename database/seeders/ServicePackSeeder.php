<?php

namespace Database\Seeders;

use App\Models\ServicePack;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Service;

class ServicePackSeeder extends Seeder
{
    public function run()
    {
        // Vider d'abord la table
        DB::table('service_packs')->truncate();


        // Récupérer les services existants sous forme de tableau [nom => id]
        $services = Service::pluck('id', 'title');

        // Web Development Packs (service.blade.php)
        ServicePack::create([
            'service_id' => $services['Création de site web'],
            'pack_type' => 'Basic',
            'price' => 19.00,
            'features' => [
                'Site vitrine simple',
                'Design responsive',
                'Jusqu\'à 5 pages',
                'Formulaire de contact',
                'Optimisation SEO de base'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Création de site web'],
            'pack_type' => 'Pro',
            'price' => 49.00,
            'features' => [
                'Site vitrine avancé',
                'Design personnalisé',
                'Jusqu\'à 10 pages',
                'Formulaires avancés',
                'SEO optimisé',
                'Intégration réseaux sociaux'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Création de site web'],
            'pack_type' => 'Premium',
            'price' => 99.00,
            'features' => [
                'Site e-commerce complet',
                'Design sur mesure',
                'Pages illimitées',
                'Système de paiement',
                'SEO avancé',
                'Support premium',
                'Formation incluse'
            ]
        ]);

        // Google Ads Packs (serviceOne.blade.php)
        ServicePack::create([
            'service_id' => $services['Google Ads'],
            'pack_type' => 'Basic',
            'price' => 19.00,
            'features' => [
                'Mise en place d\'une campagne Search',
                'Rédaction de 3 annonces',
                'Suivi des clics',
                'Rapport après 15 jours'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Google Ads'],
            'pack_type' => 'Pro',
            'price' => 49.00,
            'features' => [
                'Tout le Basic',
                'Gestion de plusieurs campagnes (Search, Display)',
                'Optimisation hebdomadaire',
                'Rapport détaillé + recommandations'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Google Ads'],
            'pack_type' => 'Premium',
            'price' => 99.00,
            'features' => [
                'Tout le Pro',
                'Gestion multi-campagnes avancée',
                'Optimisation quotidienne',
                'Stratégie personnalisée',
                'Support dédié'
            ]
        ]);

        // Meta Ads Packs (serviceTwo.blade.php)
        ServicePack::create([
            'service_id' => $services['Meta Ads'],
            'pack_type' => 'Basic',
            'price' => 19.00,
            'features' => [
                'Mise en place d\'une campagne simple',
                'Création de 2 visuels + 2 textes',
                'Ciblage basique',
                'Rapport après 15 jours'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Meta Ads'],
            'pack_type' => 'Pro',
            'price' => 49.00,
            'features' => [
                'Tout le Basic',
                'Gestion de plusieurs audiences',
                'Création de 4 visuels + 4 textes',
                'Test A/B',
                'Rapport hebdomadaire'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Meta Ads'],
            'pack_type' => 'Premium',
            'price' => 99.00,
            'features' => [
                'Tout le Pro',
                'Stratégie publicitaire complète',
                'Création de 8 visuels + 8 textes',
                'Tests A/B avancés',
                'Optimisation quotidienne',
                'Support prioritaire'
            ]
        ]);

        // Community Management Packs (serviceThree.blade.php)
        ServicePack::create([
            'service_id' => $services['Community Management'],
            'pack_type' => 'Basic',
            'price' => 19.00,
            'features' => [
                '3 publications / semaine',
                'Gestion d\'une plateforme (Facebook ou Instagram)',
                'Modération des commentaires/messages',
                'Rapport mensuel'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Community Management'],
            'pack_type' => 'Pro',
            'price' => 49.00,
            'features' => [
                'Tout le Basic',
                '5 publications / semaine',
                'Gestion de 2 plateformes',
                'Création de stories/reels',
                'Reporting détaillé'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Community Management'],
            'pack_type' => 'Premium',
            'price' => 99.00,
            'features' => [
                'Tout le Pro',
                '7 publications / semaine',
                'Gestion de 3 plateformes',
                'Organisation de concours',
                'Analyse approfondie + recommandations stratégiques'
            ]
        ]);

        // Branding Packs (serviceFour.blade.php)
        ServicePack::create([
            'service_id' => $services['Rebranding & Identité Visuelle'],
            'pack_type' => 'Basic',
            'price' => 79.00,
            'features' => [
                'Création d\'un logo simple',
                'Palette de couleurs + typographie',
                'Kit de base pour réseaux sociaux'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Rebranding & Identité Visuelle'],
            'pack_type' => 'Pro',
            'price' => 249.00,
            'features' => [
                'Branding complet + stratégie visuelle',
                'Création de visuels personnalisés pour site, pub et réseaux',
                'Identité cohérente multi-supports'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Rebranding & Identité Visuelle'],
            'pack_type' => 'Premium',
            'price' => 499.00,
            'features' => [
                'Tout le Pro',
                'Logo professionnel avec déclinaisons',
                'Charte graphique complète (PDF)',
                'Templates pour tous les réseaux sociaux',
                'Guide d\'utilisation de la marque',
                'Support de communication premium'
            ]
        ]);

        // Maintenance Packs (serviceDetails.blade.php)
        ServicePack::create([
            'service_id' => $services['Maintenance & Support Technique'],
            'pack_type' => 'Basic',
            'price' => 39.00,
            'features' => [
                'Mises à jour mensuelles (plugins + sécurité)',
                'Sauvegarde hebdomadaire',
                'Support par mail (réponse en 48h)'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Maintenance & Support Technique'],
            'pack_type' => 'Pro',
            'price' => 79.00,
            'features' => [
                'Tout le Basic',
                'Mises à jour hebdomadaires',
                'Monitoring de performance (uptime + vitesse)',
                'Support mail + WhatsApp'
            ]
        ]);

        ServicePack::create([
            'service_id' => $services['Maintenance & Support Technique'],
            'pack_type' => 'Premium',
            'price' => 149.00,
            'features' => [
                'Tout le Pro',
                'Maintenance proactive 7j/7',
                'Interventions illimitées en cas de bug',
                'Priorité au support',
                'Rapport mensuel de performance'
            ]
        ]);
    }
}
