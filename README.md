# Gestion de matériels – SBCI

Application web de gestion de matériels développée dans le cadre d’un stage à la Société Burkinabè de Commerce et d’Industrie (SBCI) à Bobo-Dioulasso.

## Contexte du projet

La gestion des matériels constitue un enjeu stratégique pour les entreprises, car elle garantit la disponibilité, la traçabilité et la bonne utilisation des ressources nécessaires aux activités quotidiennes. À la SBCI, cette gestion reposait essentiellement sur des méthodes manuelles, entraînant des pertes d’informations, des lenteurs administratives et une visibilité limitée sur le cycle de vie des équipements.

Pour répondre à ces difficultés, le projet propose la conception et le développement d’une application web de gestion de matériels. Elle permet de centraliser les données, de faciliter l’attribution des équipements aux employés ou unités, d’automatiser le suivi via des fiches et la génération de codes QR, ainsi que de consulter facilement l’historique et d’effectuer des impressions.

## Objectifs

- centraliser les matériels disponibles en stock ;
- affecter les équipements aux employés ou aux unités ;
- tracer les mouvements et l’historique des actions ;
- générer des codes QR pour un suivi rapide ;
- consigner les interventions via des fiches de suivi ;
- faciliter l’impression et la consultation des informations ;
- réduire les erreurs causées par la gestion manuelle.

## Fonctionnalités principales

- authentification sécurisée ;
- gestion des employés ;
- ajout et gestion du stock ;
- attribution des matériels ;
- historique détaillé des actions ;
- génération de QR codes ;
- fiches de suivi ;
- impression de QR codes et rapports ;
- interface ergonomique et responsive.

## Stack technique

- Laravel 13
- PHP 8.3
- MySQL
- Bootstrap
- JavaScript
- Simple QrCode

## Compte de démonstration

Pour permettre aux recruteurs et visiteurs de tester rapidement l’application, un compte de démonstration est préconfiguré :

- Email : sbcigestion@gmail.com
- Mot de passe : SBCI2025!

> Ce compte est visible dans l’écran de connexion de l’application pour permettre un accès immédiat sans configuration supplémentaire.

## Démarrage rapide

### Prérequis

- PHP 8.3+
- Composer
- MySQL
- Node.js et npm

### Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Accès

Ouvrir l’URL locale et se connecter avec le compte de démonstration ci-dessus.

## Structure du projet

- `app/` : contrôleurs, modèles, logique métier ;
- `database/` : migrations et seeders ;
- `resources/views/` : vues de l’interface ;
- `routes/` : routes du système ;
- `public/` : actifs publics ;
- `tests/` : tests fonctionnels.

## Cas d’usage métier

Le système permet à l’entreprise de suivre le cycle de vie complet d’un matériel :

1. ajout au stock ;
2. attribution à un employé ;
3. suivi via QR code ;
4. fiche de suivi lors d’une intervention ;
5. historique complet des actions ;
6. consultation rapide par l’administration.

## Déploiement et publication

### Recommandation pour le portfolio

Pour que le projet soit visible par les recruteurs, la meilleure configuration est :

- backend Laravel : Railway ou Render ;
- base de données : MySQL hébergée sur Railway / Render ;
- front-end séparé : Vercel uniquement si vous avez un front dédié ;
- pour ce projet, le backend Laravel est le point central et doit être publié sur un hébergeur PHP complet.

### Variables d’environnement de production

```env
APP_NAME="Gestion Matériel SBCI"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-url
DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
```

Puis exécuter :

```bash
php artisan migrate --force
php artisan db:seed
```

## Évolution envisagée

- notifications automatiques ;
- tableaux de bord et statistiques ;
- export PDF et Excel ;
- gestion multi-rôles ;
- API de synchronisation ;
- génération automatique de rapports.

## Conclusion

Ce projet illustre une vraie application de gestion interne d’entreprise, pensée pour répondre à un besoin concret de traçabilité et de gestion du matériel. Il démontre une capacité à analyser un besoin métier, concevoir une solution, développer avec Laravel et présenter un projet structuré, fonctionnel et documenté.

---

Projet réalisé dans le cadre du stage à la SBCI, à Bobo-Dioulasso.
