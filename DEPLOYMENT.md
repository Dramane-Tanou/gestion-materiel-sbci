# Déploiement et présentation du projet

## 1. Accès de démonstration

Compte visible pour les recruteurs :

- Email : `sbcigestion@gmail.com`
- Mot de passe : `SBCI2025!`

Ce compte est créé via le seeder `DemoUserSeeder` et est intégré dans l’écran de connexion pour une démonstration immédiate.

## 2. Préparation du dépôt GitHub

1. Initialiser le dépôt si nécessaire.
2. Ajouter tous les fichiers du projet.
3. Créer un repo GitHub avec un nom clair, par exemple :
   - `gestion-materiel-sbci`
   - `gestion-materiel-stage-sbci`
4. Publier le code sur GitHub.
5. Ajouter une description orientée recruteurs :
   - "Laravel application for equipment and asset management in a company context"
   - "Stage SBCI - Gestion des matériels et traçabilité"

## 3. Déploiement backend Laravel

La solution la plus simple pour un projet Laravel complet est de déployer le backend sur Railway ou Render.

### Option recommandée : Railway

1. Créer un projet Railway.
2. Connecter le dépôt GitHub.
3. Sélectionner le service Laravel / PHP.
4. Ajouter la base de données MySQL.
5. Définir les variables d’environnement :

```env
APP_NAME="Gestion Matériel SBCI"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-app.up.railway.app
DB_CONNECTION=mysql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
```

6. Dans les commandes de build / démarrage, utiliser :

```bash
composer install --no-interaction --prefer-dist --no-progress
php artisan migrate --force
php artisan db:seed
php artisan optimize
```

## 4. Déploiement de la base de données

Créer une base MySQL, puis exécuter :

```bash
php artisan migrate --force
php artisan db:seed
```

## 5. Déploiement front-end (optionnel)

Pour ce projet, un front séparé sur Vercel n’est pas la meilleure option car l’application est un monolithe Laravel. Le plus simple est de laisser le frontend et le backend dans la même application Laravel sur Railway/Render.

Si vous gardez un front séparé, il doit surtout servir à présenter le portfolio et l’URL de la démo. Le backend monolithique reste la source principale de la fonctionnalité.

## 6. Points à mettre en avant pour les recruteurs

- Analyse du besoin réel dans une entreprise
- Modélisation UML et conception de l’application
- Développement Laravel complet
- Gestion de stock et traçabilité
- QR codes et fiches de suivi
- Historique d’actions
- Gestion des employés et d’attribution de matériels
- Mise à jour Laravel 13 depuis une base initialement conçue en Laravel 10

## 7. Commandes utiles

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## 8. Compte de démonstration

```text
Email: sbcigestion@gmail.com
Mot de passe: SBCI2025!
```

## 9. Exemple de description LinkedIn / GitHub

"Application web de gestion de matériels développée dans le cadre de mon stage à la SBCI. Le projet vise à centraliser le parc informatique, assurer la traçabilité des équipements, gérer les affectations et suivre les interventions via des fiches de suivi et des QR codes. Stack : Laravel 13, PHP, MySQL, Bootstrap, JavaScript."
