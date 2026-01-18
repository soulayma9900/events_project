# 🔧 Guide de dépannage - Event Planner

## Problème : Routes introuvables (404)

### Solution 1 : Vérifier que le serveur Laravel est démarré

**Windows :**
```bash
# Méthode 1 : Via le script
start-server.bat

# Méthode 2 : Via la ligne de commande
php artisan serve
```

Le serveur doit afficher :
```
INFO  Server running on [http://127.0.0.1:8000]
```

### Solution 2 : Nettoyer tous les caches

```bash
php artisan optimize:clear
```

Cette commande nettoie :
- Cache de configuration
- Cache de routes
- Cache de vues
- Cache d'événements

### Solution 3 : Vérifier les routes

```bash
php artisan route:list
```

Vous devriez voir toutes les routes listées, y compris `/login` et `/`.

### Solution 4 : Vérifier la configuration

1. Vérifiez que le fichier `.env` existe
2. Vérifiez que `APP_KEY` est défini :
```bash
php artisan key:generate
```

### Solution 5 : Utiliser XAMPP Apache

Si vous utilisez XAMPP, configurez un VirtualHost :

**1. Éditez `C:\xampp82\apache\conf\extra\httpd-vhosts.conf` :**
```apache
<VirtualHost *:80>
    ServerName eventplanner.local
    DocumentRoot "C:/xampp82/htdocs/projets_laravel/public"
    <Directory "C:/xampp82/htdocs/projets_laravel/public">
        AllowOverride All
        Require all granted
        Options Indexes FollowSymLinks
    </Directory>
</VirtualHost>
```

**2. Éditez `C:\Windows\System32\drivers\etc\hosts` (en tant qu'administrateur) :**
```
127.0.0.1    eventplanner.local
```

**3. Redémarrez Apache dans XAMPP**

**4. Accédez à :** `http://eventplanner.local/login`

## Problème : Erreur 500

### Vérifier les logs
```bash
# Voir les logs en temps réel
tail -f storage/logs/laravel.log
```

### Vérifier les permissions
```bash
# Windows PowerShell (en tant qu'administrateur)
icacls storage /grant Users:F /T
icacls bootstrap/cache /grant Users:F /T
```

## Problème : Images non affichées

```bash
php artisan storage:link
```

Vérifiez que le lien symbolique existe dans `public/storage`.

## Problème : Base de données

### Vérifier la connexion
```bash
php artisan migrate:status
```

### Réinitialiser la base de données
```bash
php artisan migrate:fresh
```

## Commandes de diagnostic

```bash
# Vérifier la version PHP
php -v

# Vérifier Composer
composer --version

# Vérifier les routes
php artisan route:list

# Vérifier la configuration
php artisan config:show

# Tester la connexion à la base de données
php artisan tinker
>>> DB::connection()->getPdo();
```

## Contact et support

Si le problème persiste :
1. Vérifiez les logs dans `storage/logs/laravel.log`
2. Activez le mode debug dans `.env` : `APP_DEBUG=true`
3. Vérifiez que toutes les dépendances sont installées : `composer install`

