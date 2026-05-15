# Spec 01 — Authentification (US1)

## Contexte
Setup initial Laravel + Breeze + structure projet avec workflow AI-assisted.

## User Story
**US1** — En tant qu'utilisateur, je veux créer mon compte, me connecter et me déconnecter.

## Étapes techniques

### 1. Setup Laravel
```bash
composer create-project laravel/laravel interview-prep
cd interview-prep
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
touch database/database.sqlite
php artisan migrate
```

### 2. Créer AGENTS.md
- Fichier à la racine du projet
- Documenter le workflow AI-assisted

### 3. Créer dossier specs/
```bash
mkdir specs
```

### 4. Créer ce fichier dans specs/

### 5. Premier commit
```bash
git add .
git commit -m "feat(init): Laravel setup + Breeze auth + AGENTS.md [AI-assisted]"
```

## Critères d'acceptation
- [ ] Page `/register` fonctionnelle
- [ ] Page `/login` fonctionnelle
- [ ] Bouton déconnexion dans le header
- [ ] Routes protégées par middleware `auth`
- [ ] Fichier `AGENTS.md` créé
- [ ] Dossier `specs/` créé

## Notes
- Utiliser SQLite pour la simplicité
- Breeze gère déjà l'auth, juste vérifier que tout fonctionne
