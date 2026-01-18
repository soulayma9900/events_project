# Event Planner - Application Laravel

Application de gestion d'événements développée avec Laravel.

## 🚀 Démarrage rapide

### Prérequis
- PHP >= 8.1
- Composer
- MySQL/MariaDB
- XAMPP (optionnel)

### Installation

1. **Installer les dépendances**
```bash
composer install
```

2. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configurer la base de données dans `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_planner
DB_USERNAME=root
DB_PASSWORD=
```

4. **Créer la base de données**
```sql
CREATE DATABASE event_planner;
```

5. **Exécuter les migrations**
```bash
php artisan migrate
```

6. **Créer le lien symbolique pour le stockage**
```bash
php artisan storage:link
```

### Démarrage du serveur

#### Option 1 : Serveur Laravel intégré (Recommandé)
```bash
php artisan serve
```
Puis accédez à : **http://127.0.0.1:8000**

#### Option 2 : Script Windows
Double-cliquez sur `start-server.bat`

#### Option 3 : XAMPP Apache
1. Configurez un VirtualHost pointant vers `public/`
2. Activez mod_rewrite dans Apache
3. Accédez via votre domaine configuré

### Nettoyage du cache
```bash
php artisan optimize:clear
```

## 📁 Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php      # Authentification
│   │   ├── EventController.php     # Gestion des événements
│   │   ├── CategoryController.php  # Gestion des catégories
│   │   ├── RegistrationController.php # Inscriptions
│   │   ├── DashboardController.php   # Dashboard admin
│   │   └── ProfileController.php      # Profil utilisateur
│   └── Middleware/
│       ├── AdminMiddleware.php     # Protection admin
│       └── UserMiddleware.php      # Protection utilisateur
├── Models/
│   ├── User.php
│   ├── Event.php
│   ├── Category.php
│   └── Registration.php
resources/
└── views/
    ├── admin/          # Vues administration
    ├── auth/           # Vues authentification
    ├── events/         # Vues événements
    ├── user/           # Vues utilisateur
    └── layouts/        # Layouts
```

## 🔐 Comptes par défaut

Après avoir créé un utilisateur admin via la base de données :
- **Email**: admin@eventplanner.com
- **Password**: password
- **Role**: admin

## 🛠️ Commandes utiles

```bash
# Nettoyer tous les caches
php artisan optimize:clear

# Voir toutes les routes
php artisan route:list

# Créer un utilisateur admin (Tinker)
php artisan tinker
>>> User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => Hash::make('password'), 'role' => 'admin']);

# Exécuter les migrations
php artisan migrate

# Exécuter les migrations avec seeders
php artisan migrate --seed
```

## 📝 Routes principales

- `/` - Page d'accueil
- `/login` - Connexion
- `/register` - Inscription
- `/events` - Liste des événements
- `/events/{id}` - Détails d'un événement
- `/admin/dashboard` - Dashboard admin
- `/admin/events` - Gestion des événements
- `/admin/categories` - Gestion des catégories
- `/admin/registrations` - Liste des inscriptions
- `/profile` - Profil utilisateur
- `/my-registrations` - Mes inscriptions

## ⚠️ Résolution de problèmes

### Erreur 404 sur les routes
1. Vérifiez que le serveur Laravel est démarré : `php artisan serve`
2. Nettoyez le cache : `php artisan optimize:clear`
3. Vérifiez les routes : `php artisan route:list`

### Erreur de base de données
1. Vérifiez la configuration dans `.env`
2. Vérifiez que MySQL est démarré
3. Vérifiez que la base de données existe

### Images non affichées
1. Créez le lien symbolique : `php artisan storage:link`
2. Vérifiez les permissions du dossier `storage/`

### Erreur de permissions
```bash
# Windows (PowerShell en tant qu'administrateur)
icacls storage /grant Users:F /T
icacls bootstrap/cache /grant Users:F /T
```

## 📄 Licence

Ce projet est sous licence MIT.
