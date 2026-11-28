# DevCreativ — Site d'agence et gestion des services

Application web **Laravel** pour une agence digitale. Le site vitrine présente les services de l'agence (création de sites, Google Ads, Meta Ads, community management, rebranding, maintenance). Un espace administrateur permet de gérer les services, les packs, les demandes des clients et la newsletter.

## Fonctionnalités

### Site public
- Pages d'accueil, services, tarifs, projets, équipe, blog, FAQ et contact
- **Demande de service** : le client choisit un service et un pack, puis envoie sa demande
- **Formulaire de contact**
- **Inscription à la newsletter**
- E-mails automatiques : confirmation au client et notification à l'agence

### Espace administrateur
- Tableau de bord et statistiques
- **CRUD** des services et des packs de services
- Suivi des demandes de service (lues / non lues)
- Gestion des abonnés à la newsletter : activer, désactiver, supprimer, exporter
- Envoi d'un e-mail à tous les abonnés
- Accès protégé par authentification et rôle administrateur

## Technologies

| Domaine | Outils |
| --- | --- |
| Backend | PHP 8.2, Laravel 11 |
| Vues | Blade, Bootstrap |
| Base de données | MySQL, Eloquent ORM, migrations |
| E-mails | Laravel Mail (Mailables), file d'attente |
| Build | Vite |

## Lancer le projet

Prérequis : PHP 8.2 ou plus récent, Composer, Node.js et MySQL (XAMPP ou WAMP par exemple).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Dans `.env`, renseigne la connexion MySQL :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agiletech
DB_USERNAME=root
DB_PASSWORD=
```

Crée la base, puis lance les migrations :

```bash
php artisan migrate
```

Démarre l'application :

```bash
npm run dev
php artisan serve
```

Le site s'ouvre sur http://localhost:8000

Pour envoyer de vrais e-mails, configure les variables `MAIL_*` du fichier `.env` (par défaut, `MAIL_MAILER=log` écrit les e-mails dans `storage/logs`).

## Structure

```
app/
├── Http/Controllers/
│   ├── Admin/                 Services, packs, demandes, newsletter, tableau de bord
│   ├── FrontendController/    Pages publiques, contact, demandes
│   └── AuthController.php
├── Http/Middleware/AdminMiddleware.php
├── Mail/                      E-mails de contact, demandes, newsletter
└── Models/                    Service, ServicePack, ServiceRequest, Newsletter, User
database/migrations/
resources/views/
├── frontend/   Site public
├── admin/      Espace administrateur
├── auth/       Connexion et inscription
└── emails/     Modèles d'e-mails
routes/web.php
```
