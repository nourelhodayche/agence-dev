<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServicePack;

class UpdateServicesAndPacksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supprimer les données existantes
        ServicePack::truncate();
        Service::truncate();

        // Créer les services
        $services = [
            [
                'title' => 'Création de site web',
                'description' => 'Solutions de développement web sur mesure',
                'redirect_route' => 'service',
                'is_active' => true,
            ],
            [
                'title' => 'Google Ads',
                'description' => 'Gestion de campagnes Google Ads performantes',
                'redirect_route' => 'serviceOne',
                'is_active' => true,
            ],
            [
                'title' => 'Meta Ads',
                'description' => 'Publicité sur les réseaux sociaux Meta',
                'redirect_route' => 'serviceTwo',
                'is_active' => true,
            ],
            [
                'title' => 'Community Management',
                'description' => 'Gestion professionnelle de vos réseaux sociaux',
                'redirect_route' => 'serviceThree',
                'is_active' => true,
            ],
            [
                'title' => 'Rebranding & Identité Visuelle',
                'description' => 'Création et refonte d\'identité de marque',
                'redirect_route' => 'serviceFour',
                'is_active' => true,
            ],
            [
                'title' => 'Maintenance & Support Technique',
                'description' => 'Support et maintenance de vos solutions web',
                'redirect_route' => 'serviceDetails',
                'is_active' => true,
            ]
        ];

        foreach ($services as $serviceData) {
            Service::create($serviceData);
        }

        // Créer les packs pour chaque service
        $packTypes = ['Basic', 'Pro', 'Premium'];
        $services = Service::all();

        foreach ($services as $service) {
            foreach ($packTypes as $index => $type) {
                $basePrice = ($index + 1) * 29.99;
                $features = $this->getFeatures($service->title, $type);
                
                ServicePack::create([
                    'service_name' => $service->title,
                    'pack_type' => $type,
                    'price' => $basePrice,
                    'features' => $features,
                    'is_active' => true
                ]);
            }
        }
    }

    private function getFeatures($service, $type)
    {
        $features = [
            'Création de site web' => [
                'Basic' => [
                    'Site vitrine simple',
                    'Jusqu\'à 5 pages',
                    'Design responsive',
                    'Formulaire de contact',
                    'SEO de base'
                ],
                'Pro' => [
                    'Site vitrine avancé',
                    'Jusqu\'à 10 pages',
                    'Design personnalisé',
                    'Formulaires avancés',
                    'SEO optimisé',
                    'Intégration réseaux sociaux'
                ],
                'Premium' => [
                    'Site e-commerce ou application web',
                    'Pages illimitées',
                    'Design sur mesure',
                    'Fonctionnalités avancées',
                    'SEO premium',
                    'Maintenance mensuelle',
                    'Support prioritaire'
                ]
            ],
            'Google Ads' => [
                'Basic' => [
                    'Configuration compte',
                    '1 campagne',
                    'Mots-clés basiques',
                    'Rapport mensuel',
                    'Support email'
                ],
                'Pro' => [
                    'Configuration avancée',
                    'Jusqu\'à 3 campagnes',
                    'Mots-clés recherchés',
                    'Rapports hebdomadaires',
                    'Support téléphonique',
                    'Optimisation continue'
                ],
                'Premium' => [
                    'Configuration premium',
                    'Campagnes illimitées',
                    'Stratégie sur mesure',
                    'Rapports personnalisés',
                    'Support prioritaire',
                    'Optimisation quotidienne',
                    'Remarketing avancé'
                ]
            ],
            'Meta Ads' => [
                'Basic' => [
                    'Configuration Facebook Ads',
                    '1 campagne',
                    'Ciblage de base',
                    'Rapport mensuel',
                    'Support email'
                ],
                'Pro' => [
                    'Facebook & Instagram Ads',
                    'Jusqu\'à 3 campagnes',
                    'Ciblage avancé',
                    'Rapports hebdomadaires',
                    'Support téléphonique',
                    'A/B Testing'
                ],
                'Premium' => [
                    'Tous réseaux Meta',
                    'Campagnes illimitées',
                    'Ciblage expert',
                    'Rapports personnalisés',
                    'Support prioritaire',
                    'Stratégie omnicanale',
                    'Création contenu'
                ]
            ],
            'Community Management' => [
                'Basic' => [
                    '2 réseaux sociaux',
                    '3 posts par semaine',
                    'Modération basique',
                    'Rapport mensuel',
                    'Support email'
                ],
                'Pro' => [
                    '3 réseaux sociaux',
                    '5 posts par semaine',
                    'Modération avancée',
                    'Stories hebdomadaires',
                    'Support téléphonique',
                    'Calendrier éditorial'
                ],
                'Premium' => [
                    '4+ réseaux sociaux',
                    'Posts quotidiens',
                    'Modération 7j/7',
                    'Stories quotidiennes',
                    'Support prioritaire',
                    'Stratégie personnalisée',
                    'Création contenu premium'
                ]
            ],
            'Rebranding & Identité Visuelle' => [
                'Basic' => [
                    'Logo simple',
                    'Charte couleurs',
                    'Typographie',
                    'Carte de visite',
                    'Format source'
                ],
                'Pro' => [
                    'Logo professionnel',
                    'Charte graphique complète',
                    'Papeterie d\'entreprise',
                    'Réseaux sociaux',
                    'Formats adaptés',
                    'Révisions illimitées'
                ],
                'Premium' => [
                    'Logo premium',
                    'Identité visuelle complète',
                    'Kit de marque',
                    'Templates personnalisés',
                    'Supports marketing',
                    'Accompagnement stratégique',
                    'Droits exclusifs'
                ]
            ],
            'Maintenance & Support Technique' => [
                'Basic' => [
                    'Mises à jour mensuelles',
                    'Sauvegardes hebdomadaires',
                    'Support email',
                    'Temps réponse 48h',
                    'Rapport mensuel'
                ],
                'Pro' => [
                    'Mises à jour hebdomadaires',
                    'Sauvegardes quotidiennes',
                    'Support téléphonique',
                    'Temps réponse 24h',
                    'Optimisation performance',
                    'Sécurité renforcée'
                ],
                'Premium' => [
                    'Mises à jour en temps réel',
                    'Sauvegardes temps réel',
                    'Support prioritaire 24/7',
                    'Temps réponse 2h',
                    'Monitoring avancé',
                    'Sécurité maximale',
                    'Développements sur mesure'
                ]
            ]
        ];

        return $features[$service][$type] ?? [];
    }
}
