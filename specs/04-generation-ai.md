# Spec 04 — Génération AI de Questions (US11-US13)

## Contexte
Intégration API Groq pour générer 5 questions d'entretien techniques réalistes basées sur le titre et l'explication du concept.

## User Stories
- **US11** — Générer 5 questions d'entretien via AI
- **US12** — Voir l'historique des générations
- **US13** — Supprimer une génération

## Configuration

### .env
```
GROQ_API_KEY=votre_cle_api_ici
```

### config/services.php
```php
'groq' => [
    'api_key' => env('GROQ_API_KEY'),
],
```

## Service GroqAIService

### Fichier `app/Services/GroqAIService.php`
```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqAIService
{
    private string $apiKey;
    private string $baseUrl = 'https://api.groq.com/openai/v1';

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
    }

    public function generateInterviewQuestions(string $title, string $explanation): array
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->baseUrl . '/chat/completions', [
                'model' => 'llama-3.1-8b-instant',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Tu es un expert en entretiens techniques backend PHP/Laravel. Génère 5 questions d'entretien réalistes et techniques en français.'
                    ],
                    [
                        'role' => 'user',
                        'content' => "Concept technique : $title

Explication : $explanation

Génère exactement 5 questions d'entretien techniques réalistes sous forme de JSON array de strings. Réponds UNIQUEMENT avec le JSON, sans texte avant ou après."
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 1024,
            ]);

            if (!$response->successful()) {
                Log::error('Groq API error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new \Exception('L'API AI est temporairement indisponible. Statut : ' . $response->status());
            }

            $content = $response->json('choices.0.message.content');

            // Extraction du JSON
            preg_match('/\[[\s\S]*\]/', $content, $matches);
            $questions = json_decode($matches[0] ?? '[]', true);

            if (empty($questions) || !is_array($questions)) {
                $lines = array_filter(explode("
", $content), fn($l) => str_contains($l, '?'));
                $questions = array_values($lines);
            }

            return array_slice($questions, 0, 5);

        } catch (\Exception $e) {
            Log::error('Question generation failed', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
```

## Modèle de données

### Migration `question_generations`
```php
Schema::create('question_generations', function (Blueprint $table) {
    $table->id();
    $table->foreignId('concept_id')->constrained()->cascadeOnDelete();
    $table->json('questions');
    $table->timestamps();
});
```

### Modèle `QuestionGeneration`
```php
class QuestionGeneration extends Model
{
    use HasFactory;

    protected $fillable = ['concept_id', 'questions'];
    protected $casts = ['questions' => 'array'];

    public function concept(): BelongsTo
    {
        return $this->belongsTo(Concept::class);
    }
}
```

## Contrôleur
- `QuestionGenerationController`
- Methods : generate (POST), destroy (DELETE)

## Routes
```php
Route::post('domains/{domain}/concepts/{concept}/questions/generate', 
    [QuestionGenerationController::class, 'generate'])
    ->name('questions.generate');

Route::delete('questions/{generation}', 
    [QuestionGenerationController::class, 'destroy'])
    ->name('questions.destroy');
```

## Vue — Section dans concepts/show.blade.php
```blade
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-medium text-gray-900">Questions d'entretien</h3>
        <form action="{{ route('questions.generate', [$domain, $concept]) }}" method="POST">
            @csrf
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                🤖 Générer des questions
            </button>
        </form>
    </div>

    @if(session('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    @if($concept->questionGenerations->isEmpty())
        <p class="text-gray-500 text-sm">Aucune question générée.</p>
    @else
        <div class="space-y-4">
            @foreach($concept->questionGenerations->sortByDesc('created_at') as $generation)
                <div class="border rounded-lg p-4">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-xs text-gray-500">{{ $generation->created_at->format('d/m/Y H:i') }}</span>
                        <form action="{{ route('questions.destroy', $generation) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Supprimer cette génération ?')" class="text-red-500 hover:text-red-700 text-xs">
                                Supprimer
                            </button>
                        </form>
                    </div>
                    <ol class="list-decimal list-inside space-y-2">
                        @foreach($generation->questions as $question)
                            <li class="text-sm text-gray-700">{{ $question }}</li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>
    @endif
</div>
```

## Critères d'acceptation
- [ ] Bouton "Générer des questions" sur la page détail
- [ ] Appel API Groq avec titre + explication
- [ ] Sauvegarde des 5 questions en base (JSON)
- [ ] Affichage immédiat après génération
- [ ] Message d'erreur propre si l'API ne répond pas
- [ ] Historique chronologique avec date/heure
- [ ] Suppression d'une génération avec confirmation

## Notes
- Modèle Groq : `llama-3.1-8b-instant` (remplace `llama3-8b-8192` désactivé)
- Timeout : 30 secondes
- Clé API uniquement dans `.env`
- Gestion des erreurs : message user-friendly, pas de page blanche
