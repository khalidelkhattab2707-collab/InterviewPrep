# Spec 02 — Gestion des Domaines (US2-US4)

## Contexte
CRUD complet des domaines techniques avec badges colorés et statistiques de progression.

## User Stories
- **US2** — Voir la liste des domaines avec nombre de concepts total et maîtrisés
- **US3** — Créer un domaine avec nom et couleur de badge
- **US4** — Modifier / Supprimer un domaine

## Modèle de données

### Migration `domains`
```php
Schema::create('domains', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->string('name');
    $table->string('color', 7)->default('#3B82F6');
    $table->timestamps();
});
```

### Modèle `Domain`
```php
class Domain extends Model
{
    protected $fillable = ['user_id', 'name', 'color'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function concepts(): HasMany
    {
        return $this->hasMany(Concept::class);
    }

    public function masteredConceptsCount(): int
    {
        return $this->concepts()->where('status', 'maitrise')->count();
    }
}
```

## Contrôleur
- `DomainController` — resource controller
- Methods : index, create, store, edit, update, destroy
- Policy `DomainPolicy` avec méthodes view, update, delete

## Routes
```php
Route::resource('domains', DomainController::class);
```

## Vues Blade
- `domains/index.blade.php` — Cartes avec badge coloré, barre de progression
- `domains/create.blade.php` — Formulaire nom + sélecteur de couleur
- `domains/edit.blade.php` — Formulaire pré-rempli

## Critères d'acceptation
- [ ] Liste des domaines avec progression visuelle
- [ ] Création avec validation (nom unique par user)
- [ ] Modification du nom et de la couleur
- [ ] Suppression avec confirmation
- [ ] Lien "Voir les concepts" sur chaque domaine

## Notes
- Utiliser `withCount('concepts')` pour optimiser les requêtes
- Couleur par défaut : `#3B82F6`
- Barre de progression : `(maîtrisés / total) * 100%`
