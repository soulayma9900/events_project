# 🔐 Comptes de test - Event Planner

## Comptes disponibles

### Administrateur
- **Email:** `admin@eventplanner.com`
- **Mot de passe:** `password`
- **Rôle:** Admin
- **Accès:** Dashboard admin, gestion des événements, catégories, inscriptions

### Utilisateur 1
- **Email:** `john@example.com`
- **Mot de passe:** `password`
- **Rôle:** User
- **Accès:** Voir les événements, s'inscrire, gérer son profil

### Utilisateur 2
- **Email:** `jane@example.com`
- **Mot de passe:** `password`
- **Rôle:** User
- **Accès:** Voir les événements, s'inscrire, gérer son profil

## Instructions de connexion

1. Accédez à : **http://127.0.0.1:8000/login**
2. Entrez l'email et le mot de passe d'un des comptes ci-dessus
3. Cliquez sur "Se connecter"

## Redirections après connexion

- **Admin** → `/admin/dashboard`
- **User** → `/events`

## Créer de nouveaux utilisateurs

### Via l'interface
1. Allez sur `/register`
2. Remplissez le formulaire
3. Le compte sera créé avec le rôle "user"

### Via la base de données (Admin uniquement)
```sql
INSERT INTO users (name, email, password, role, created_at, updated_at) 
VALUES ('Nom', 'email@example.com', '$2y$10$...', 'admin', NOW(), NOW());
```

### Via Tinker
```bash
php artisan tinker
```
```php
User::create([
    'name' => 'Nouvel Admin',
    'email' => 'admin2@test.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);
```

## Réinitialiser les utilisateurs de test

```bash
php artisan db:seed --class=UserSeeder
```

Cette commande créera les utilisateurs s'ils n'existent pas déjà.

