# 📚 Cahier de Texte - API Laravel

## 🚀 Installation (3 étapes)

### 1. Installer les dépendances
```bash
composer install
```

### 2. Configurer l'environnement
```bash
copy .env.example .env
php artisan key:generate
```

Puis modifie `.env` avec tes infos MySQL :
```env
DB_DATABASE=cahier_de_texte
DB_USERNAME=root
DB_PASSWORD=ton_mot_de_passe
```

### 3. Créer la base et lancer
```sql
-- Dans MySQL/phpMyAdmin :
CREATE DATABASE cahier_de_texte;
```

```bash
php artisan migrate --seed
php artisan serve
```

**C'est tout !** L'API est sur http://localhost:8000

---

## 🔐 Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | admin@cahierdetexte.ma | password123 |
| Professeur | youssef.benani@cahierdetexte.ma | password123 |

---

## 📡 Tester l'API

### Connexion Admin
```bash
curl -X POST http://localhost:8000/api/auth/admin/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@cahierdetexte.ma","password":"password123"}'
```

### Connexion Professeur
```bash
curl -X POST http://localhost:8000/api/auth/professeur/login \
  -H "Content-Type: application/json" \
  -d '{"email":"youssef.benani@cahierdetexte.ma","password":"password123"}'
```

### Utiliser le token
```bash
curl http://localhost:8000/api/admin/dashboard \
  -H "Authorization: Bearer VOTRE_TOKEN"
```

---

## 📋 Endpoints principaux

| Route | Description |
|-------|-------------|
| POST `/api/auth/admin/login` | Connexion admin |
| POST `/api/auth/professeur/login` | Connexion prof |
| GET `/api/admin/dashboard` | Dashboard admin |
| GET `/api/professeur/dashboard` | Dashboard prof |
| GET `/api/admin/professeurs` | Liste des profs |
| GET `/api/admin/filieres` | Liste des filières |
| GET `/api/professeur/mes-affectations` | Mes cours |
| POST `/api/professeur/cahiers` | Ajouter une séance |

---

## 🔧 Commandes utiles

```bash
# Réinitialiser la base
php artisan migrate:fresh --seed

# Voir les routes
php artisan route:list --path=api

# Vider le cache
php artisan optimize:clear
```
