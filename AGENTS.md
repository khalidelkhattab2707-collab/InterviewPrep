# AGENTS.md — InterviewPrep

## Objectif de l'application

Application Laravel de préparation aux entretiens techniques backend et Laravel.  
Un utilisateur connecté crée des **domaines techniques** (OOP, Laravel, MySQL, API REST…), y rattache des **concepts** (notes de révision par sujet), suit son **niveau de maîtrise** sur chaque concept, et génère des **questions d'entretien réalistes** via l'API Groq (LLM).

---

## Stack technique

| Couche         | Technologie                                      |
|----------------|--------------------------------------------------|
| Framework      | Laravel 13, PHP 8.3                              |
| Base de données| MySQL (Xampp, port 3306)                 |
| Frontend       | Blade **pur** — zéro JS framework               |
| Auth           | Laravel Breeze                                   |
| HTTP externe   | `Http::` facade (zéro package supplémentaire)    |
| LLM            | Groq API — `llama-3.1-8b-instant`               |

---

## Workflow AI-Assisted (OpenCode)

### Règles obligatoires

- Chaque feature = **1 fichier** dans `specs/`
- Mode **Plan** avant **Build** pour chaque feature
- Commits avec mention `[AI-assisted]`
- Clé API Groq dans `.env` **uniquement** — jamais dans le code

### Agent utilisé

**OpenCode** — [opencode.ai](https://opencode.ai) (mode terminal dans VSCode)

### Commandes OpenCode

```bash
# Mode Plan
opencode plan --file specs/XX-feature.md

# Mode Build
opencode build --file specs/XX-feature.md
```

---

## API AI — Groq

- **Provider** : [console.groq.com](https://console.groq.com)
- **Modèle** : `llama-3.1-8b-instant` *(remplace `llama3-8b-8192` décommissionné)*
- **Facade** : `Http::` — zéro package externe
- **Clé** : `GROQ_API_KEY` dans `.env` uniquement

---

## Structure du projet

```
interview-prep/
├── AGENTS.md
├── specs/
│   ├── 01-authentification.md
│   ├── 02-domaines.md
│   ├── 03-concepts.md
│   ├── 04-generation-ai.md
│   └── 05-dashboard-bonus.md
├── app/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Domain.php
│   │   ├── Concept.php
│   │   └── GeneratedQuestion.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── DomainController.php
│   │   │   ├── ConceptController.php
│   │   │   └── GeneratedQuestionController.php
│   │   └── Requests/
│   │       ├── StoreDomainRequest.php
│   │       ├── UpdateDomainRequest.php
│   │       ├── StoreConceptRequest.php
│   │       ├── UpdateConceptRequest.php
│   │       └── UpdateConceptStatusRequest.php
│   └── Services/
└── resources/views/
    └── layouts/
        └── app.blade.php
```

---

## Architecture — Models, champs et relations

### `User`

**Relations :**
- `hasMany(Domain::class)`
- `hasMany(Concept::class)`

---

### `Domain`

**Champs :**

| Colonne    | Type    | Description              |
|------------|---------|--------------------------|
| `id`       | bigint  | Clé primaire             |
| `name`     | string  | Nom du domaine           |
| `color`    | string  | Couleur hex (ex: `#3B82F6`) |
| `user_id`  | FK      | Propriétaire             |
| `timestamps` | —     | `created_at`, `updated_at` |

**Relations :**
- `belongsTo(User::class)`
- `hasMany(Concept::class)`

---

### `Concept`

**Champs :**

| Colonne       | Type   | Description                                      |
|---------------|--------|--------------------------------------------------|
| `id`          | bigint | Clé primaire                                     |
| `title`       | string | Titre du concept                                 |
| `explanation` | text   | Note de révision                                 |
| `difficulty`  | enum   | `junior` / `mid` / `senior`                      |
| `status`      | enum   | `to_review` / `in_progress` / `mastered` (défaut : `to_review`) |
| `domain_id`   | FK     | Domaine associé                                  |
| `user_id`     | FK     | Propriétaire                                     |
| `timestamps`  | —      | `created_at`, `updated_at`                       |
| `deleted_at`  | —      | Soft delete                                      |

**Relations :**
- `belongsTo(Domain::class)`
- `belongsTo(User::class)`
- `hasMany(GeneratedQuestion::class)`

**Accessors définis dans ce model :**

```php
// Accessors — valeurs en français pour l'affichage
public function statusLabel(): string
{
    return match($this->status) {
        'to_review'   => 'À revoir',
        'in_progress' => 'En cours',
        'mastered'    => 'Maîtrisé',
    };
}

public function difficultyLabel(): string
{
    return match($this->difficulty) {
        'junior' => 'Junior',
        'mid'    => 'Mid',
        'senior' => 'Senior',
    };
}
```

> ⚠️ **Soft deletes activés** sur `Concept` — utiliser `SoftDeletes` trait + migration `deleted_at`.

---

### `GeneratedQuestion`

**Champs :**

| Colonne      | Type   | Description                        |
|--------------|--------|------------------------------------|
| `id`         | bigint | Clé primaire                       |
| `questions`  | json   | Tableau de 5 questions (string[])  |
| `concept_id` | FK     | Concept associé                    |
| `timestamps` | —      | `created_at`, `updated_at`         |

**Relations :**
- `belongsTo(Concept::class)`

---

## Conventions obligatoires — ne jamais dévier

### Routing

- Toutes les routes **nommées** : utiliser `route('concepts.index')` — jamais `'/concepts'`
- Toutes les routes **groupées** sous `middleware('auth')`
- Nommage strict :

```
domains.index     domains.create    domains.store
domains.edit      domains.update    domains.destroy

concepts.index    concepts.create   concepts.store
concepts.show     concepts.edit     concepts.update
concepts.updateStatus               concepts.destroy

questions.store   questions.destroy
```

---

### Eloquent

- `$fillable` défini dans **chaque modèle** — jamais `$guarded`
- `with()` **obligatoire** pour toutes les relations affichées dans les vues (zéro N+1)

**Exemples corrects :**

```php
// ✅ Correct
Domain::where('user_id', auth()->id())
    ->with('concepts')
    ->get();

Concept::where('user_id', auth()->id())
    ->with('domain', 'generatedQuestions')
    ->findOrFail($id);

// ❌ Interdit
Domain::all();
Concept::find($id);
```

---

### Controllers

- **3 controllers** : `DomainController`, `ConceptController`, `GeneratedQuestionController`
- **Form Request** obligatoire pour chaque action de modification :

| Action          | Form Request               |
|-----------------|----------------------------|
| domains.store   | `StoreDomainRequest`       |
| domains.update  | `UpdateDomainRequest`      |
| concepts.store  | `StoreConceptRequest`      |
| concepts.update | `UpdateConceptRequest`     |
| concepts.updateStatus | `UpdateConceptStatusRequest` |

- **Jamais** `$request->validate()` dans un controller — toujours un Form Request
- **Vérification d'appartenance** dans chaque controller avant modification :

```php
// ✅ Correct
if ($domain->user_id !== auth()->id()) {
    abort(403);
}

// ❌ Interdit — pas de Policies ni Gates
```

---

### Blade

- Layout principal : `resources/views/layouts/app.blade.php`
- `@forelse` pour **toutes** les listes — jamais `@foreach` seul
- `@auth` / `@guest` pour la navigation
- Fichiers Blade en **kebab-case** : `create-concept.blade.php`
- **Zéro logique métier** dans les fichiers Blade

---

### Sécurité

- `@csrf` sur **tous** les formulaires
- Vérification `user_id` dans **tous** les controllers avant toute modification ou suppression
- `GROQ_API_KEY` **uniquement** dans `.env`, jamais dans le code

---

### Nommage

| Élément               | Convention          | Exemple                  |
|-----------------------|---------------------|--------------------------|
| Variables & méthodes  | `camelCase` anglais | `$generatedQuestions`    |
| Texte affiché         | **Français**        | `'À revoir'`, `'Créer'`  |
| Colonnes BDD          | `snake_case` anglais| `domain_id`, `deleted_at`|
| Fichiers Blade        | `kebab-case`        | `create-concept.blade.php` |
| Form Requests         | `PascalCase`        | `StoreDomainRequest`     |

---

### Standard de code

- **PSR-12** strict
- Soft deletes sur `Concept` (`SoftDeletes` trait + colonne `deleted_at`)

---

## Ce que tu NE dois JAMAIS générer

| Interdit                          | Alternative correcte                        |
|-----------------------------------|---------------------------------------------|
| Vue.js, React, Alpine.js, Livewire | Blade pur                                  |
| `$guarded`                        | `$fillable` uniquement                      |
| Policies ou Gates                 | Vérification manuelle `abort(403)`          |
| Packages Composer non mentionnés  | Stack définie dans ce fichier uniquement    |
| SQL brut / `DB::statement()`      | Eloquent uniquement                         |
| Logique dans les Blade            | Logique dans les Controllers/Services       |
| `GROQ_API_KEY` en dur dans le code| `.env` uniquement                           |
| Routes sans nom (`->name()`)      | Toujours nommer les routes                  |
| Relations sans `with()` dans les controllers | `with()` systématique            |
| `$request->validate()` dans un controller | Form Request class                  |
| `@foreach` seul pour les listes   | `@forelse` obligatoire                      |
