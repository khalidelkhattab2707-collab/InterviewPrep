# Spec 03 — Gestion des Concepts (US5-US10)

## Contexte
CRUD des concepts de révision avec filtres, quick status toggle (AJAX), et soft deletes.

## User Stories
- **US5** — Liste des concepts avec filtres par statut
- **US6** — Créer un concept (titre, explication, difficulté, statut)
- **US7** — Voir le détail d'un concept
- **US8** — Modifier un concept
- **US9** — Changer le statut rapidement depuis la liste (AJAX)
- **US10** — Supprimer un concept (soft delete)

## Modèle de données

### Migration `concepts`
```php
Schema::create('concepts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('domain_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->text('explanation');
    $table->enum('difficulty', ['junior', 'mid', 'senior']);
    $table->enum('status', ['a_revoir', 'en_cours', 'maitrise'])->default('a_revoir');
    $table->softDeletes();
    $table->timestamps();
});
```

### Modèle `Concept`
```php
class Concept extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['domain_id', 'title', 'explanation', 'difficulty', 'status'];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function questionGenerations(): HasMany
    {
        return $this->hasMany(QuestionGeneration::class);
    }

    // Helpers pour les labels et couleurs
    public function difficultyLabel(): string { ... }
    public function statusLabel(): string { ... }
    public function statusColor(): string { ... }
    public function difficultyColor(): string { ... }
}
```

## Contrôleur
- `ConceptController` — resource controller (nested sous domains)
- Methods : index, create, store, show, edit, update, destroy, updateStatus (AJAX)
- Policy `ConceptPolicy` avec méthodes view, update, delete

## Routes (nested)
```php
Route::get('domains/{domain}/concepts', [ConceptController::class, 'index'])->name('domains.concepts.index');
Route::get('domains/{domain}/concepts/create', [ConceptController::class, 'create'])->name('domains.concepts.create');
Route::post('domains/{domain}/concepts', [ConceptController::class, 'store'])->name('domains.concepts.store');
Route::get('domains/{domain}/concepts/{concept}', [ConceptController::class, 'show'])->name('domains.concepts.show');
Route::get('domains/{domain}/concepts/{concept}/edit', [ConceptController::class, 'edit'])->name('domains.concepts.edit');
Route::put('domains/{domain}/concepts/{concept}', [ConceptController::class, 'update'])->name('domains.concepts.update');
Route::delete('domains/{domain}/concepts/{concept}', [ConceptController::class, 'destroy'])->name('domains.concepts.destroy');
Route::patch('domains/{domain}/concepts/{concept}/status', [ConceptController::class, 'updateStatus'])->name('domains.concepts.status');
```

## Vues Blade
- `concepts/index.blade.php` — Tableau avec filtres par statut, quick toggle
- `concepts/create.blade.php` — Formulaire complet
- `concepts/show.blade.php` — Détail + section questions AI
- `concepts/edit.blade.php` — Formulaire pré-rempli

## Quick Status Toggle (AJAX)
Utiliser Alpine.js dans le select :
```html
<div x-data="{ status: '{{ $concept->status }}', loading: false }">
    <select x-model="status" @change="fetch(...)">
        <option value="a_revoir">À revoir</option>
        <option value="en_cours">En cours</option>
        <option value="maitrise">Maîtrisé</option>
    </select>
</div>
```

## Critères d'acceptation
- [ ] Liste avec filtres par statut (Tous, À revoir, En cours, Maîtrisé)
- [ ] Quick status toggle en AJAX sans rechargement
- [ ] Badge couleur change instantanément
- [ ] Formulaire de création avec validation
- [ ] Page détail avec explication formatée
- [ ] Soft delete (suppression logique)

## Notes
- Le statut par défaut est "à_revoir"
- Les badges de statut : rouge (à revoir), jaune (en cours), vert (maîtrisé)
- Les badges de difficulté : bleu (junior), violet (mid), noir (senior)
