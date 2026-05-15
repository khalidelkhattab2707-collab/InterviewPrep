# Spec 05 — Dashboard & Features Bonus

## Contexte
Page d'accueil avec statistiques globales, soft deletes sur concepts, et filtres combinés.

## User Stories Bonus
- **Dashboard** — Nombre de concepts par statut, domaine le mieux maîtrisé, domaine le plus à revoir
- **Soft Deletes** — Archiver un concept au lieu de le supprimer, page "Archivés" pour restaurer
- **Filtres Combinés** — Filtrer les concepts par statut ET par niveau de difficulté simultanément

## Dashboard Controller

### Fichier `app/Http/Controllers/DashboardController.php`
```php
<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $domains = auth()->user()->domains()->withCount('concepts')->get();

        $totalConcepts = $domains->sum('concepts_count');

        $conceptsByStatus = ['a_revoir' => 0, 'en_cours' => 0, 'maitrise' => 0];
        foreach ($domains as $domain) {
            foreach ($domain->concepts as $concept) {
                $conceptsByStatus[$concept->status]++;
            }
        }

        $bestDomain = $domains->sortByDesc(fn($d) => 
            $d->concepts_count > 0 ? $d->masteredConceptsCount() / $d->concepts_count : -1
        )->first();

        $worstDomain = $domains->sortBy(fn($d) => 
            $d->concepts_count > 0 ? $d->masteredConceptsCount() / $d->concepts_count : 999
        )->first();

        $recentConcepts = auth()->user()->domains()
            ->with(['concepts' => fn($q) => $q->latest()->limit(5)])
            ->get()
            ->pluck('concepts')
            ->flatten()
            ->sortByDesc('updated_at')
            ->take(5);

        return view('dashboard', compact(
            'domains', 'totalConcepts', 'conceptsByStatus', 
            'bestDomain', 'worstDomain', 'recentConcepts'
        ));
    }
}
```

## Route Dashboard
```php
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
```

## Vue Dashboard
```blade
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tableau de bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Stats globales -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Domaines</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $domains->count() }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Concepts total</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalConcepts }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Maîtrisés</p>
                    <p class="text-3xl font-bold text-green-600">{{ $conceptsByStatus['maitrise'] }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">À revoir</p>
                    <p class="text-3xl font-bold text-red-600">{{ $conceptsByStatus['a_revoir'] }}</p>
                </div>
            </div>

            <!-- Barre de progression -->
            @if($totalConcepts > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Répartition par statut</h3>
                    <div class="flex h-4 rounded-full overflow-hidden">
                        <div class="bg-red-500" style="width: {{ ($conceptsByStatus['a_revoir'] / $totalConcepts) * 100 }}%"></div>
                        <div class="bg-yellow-500" style="width: {{ ($conceptsByStatus['en_cours'] / $totalConcepts) * 100 }}%"></div>
                        <div class="bg-green-500" style="width: {{ ($conceptsByStatus['maitrise'] / $totalConcepts) * 100 }}%"></div>
                    </div>
                    <div class="flex gap-4 mt-2 text-sm">
                        <span class="flex items-center"><span class="w-3 h-3 bg-red-500 rounded-full mr-1"></span> À revoir</span>
                        <span class="flex items-center"><span class="w-3 h-3 bg-yellow-500 rounded-full mr-1"></span> En cours</span>
                        <span class="flex items-center"><span class="w-3 h-3 bg-green-500 rounded-full mr-1"></span> Maîtrisé</span>
                    </div>
                </div>
            @endif

            <!-- Best/Worst domains -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @if($bestDomain && $bestDomain->concepts_count > 0)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Domaine le mieux maîtrisé</h3>
                        <p class="text-xl font-bold text-gray-800">{{ $bestDomain->name }}</p>
                        <p class="text-sm text-green-600 mt-1">
                            {{ $bestDomain->masteredConceptsCount() }}/{{ $bestDomain->concepts_count }} maîtrisés
                            ({{ round(($bestDomain->masteredConceptsCount() / $bestDomain->concepts_count) * 100) }}%)
                        </p>
                    </div>
                @endif

                @if($worstDomain && $worstDomain->concepts_count > 0 && $worstDomain->id !== $bestDomain?->id)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Domaine le plus à revoir</h3>
                        <p class="text-xl font-bold text-gray-800">{{ $worstDomain->name }}</p>
                        <p class="text-sm text-red-600 mt-1">
                            {{ $worstDomain->masteredConceptsCount() }}/{{ $worstDomain->concepts_count }} maîtrisés
                            ({{ round(($worstDomain->masteredConceptsCount() / $worstDomain->concepts_count) * 100) }}%)
                        </p>
                    </div>
                @endif
            </div>

            <!-- Concepts récents -->
            @if($recentConcepts->isNotEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Derniers concepts modifiés</h3>
                    <div class="space-y-3">
                        @foreach($recentConcepts as $concept)
                            <div class="flex justify-between items-center py-2 border-b last:border-0">
                                <div>
                                    <a href="{{ route('domains.concepts.show', [$concept->domain, $concept]) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                                        {{ $concept->title }}
                                    </a>
                                    <span class="text-xs text-gray-500 ml-2">{{ $concept->domain->name }}</span>
                                </div>
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $concept->statusColor() }}">
                                    {{ $concept->statusLabel() }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
```

## Soft Deletes (Bonus)

### Migration déjà faite dans concepts (`$table->softDeletes()`)

### Route pour les archivés
```php
Route::get('domains/{domain}/concepts/archived', [ConceptController::class, 'archived'])->name('domains.concepts.archived');
Route::patch('domains/{domain}/concepts/{concept}/restore', [ConceptController::class, 'restore'])->name('domains.concepts.restore');
```

### Methods dans ConceptController
```php
public function archived(Domain $domain): View
{
    $this->authorize('view', $domain);
    $concepts = $domain->concepts()->onlyTrashed()->get();
    return view('concepts.archived', compact('domain', 'concepts'));
}

public function restore(Domain $domain, $conceptId): RedirectResponse
{
    $concept = Concept::withTrashed()->findOrFail($conceptId);
    $this->authorize('update', $concept);
    $concept->restore();
    return redirect()->route('domains.concepts.index', $domain)->with('success', 'Concept restauré.');
}
```

## Filtres Combinés (Bonus)

### Dans ConceptController@index
```php
$query = $domain->concepts();

if ($request->has('status') && in_array($request->status, ['a_revoir', 'en_cours', 'maitrise'])) {
    $query->where('status', $request->status);
}

if ($request->has('difficulty') && in_array($request->difficulty, ['junior', 'mid', 'senior'])) {
    $query->where('difficulty', $request->difficulty);
}

$concepts = $query->orderBy('created_at', 'desc')->get();
```

### Dans la vue
Ajouter un second dropdown pour la difficulté à côté du filtre statut.

## Critères d'acceptation
- [ ] Dashboard avec 4 cartes de stats
- [ ] Barre de progression colorée par statut
- [ ] Domaine le mieux maîtrisé et le plus à revoir
- [ ] 5 derniers concepts modifiés
- [ ] Page des concepts archivés (soft deletes)
- [ ] Restauration d'un concept archivé
- [ ] Filtre combiné statut + difficulté (optionnel)

## Notes
- Le dashboard est la page d'accueil post-login
- Les données sont calculées via Eloquent (pas de raw SQL)
- Responsive design avec Tailwind
