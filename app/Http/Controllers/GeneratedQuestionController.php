<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Concept;
use App\Models\GeneratedQuestion;
use App\Services\GroqAIService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Exception;

class GeneratedQuestionController extends Controller
{
    public function generate(Request $request, Domain $domain, Concept $concept): RedirectResponse
    {
        if ($concept->user_id !== auth()->id()) {
            abort(403);
        }

        try {
            $groqService = new GroqAIService();
            $questions = $groqService->generateInterviewQuestions(
                $concept->title,
                $concept->explanation
            );

            $concept->generatedQuestions()->create([
                'questions' => $questions,
            ]);

            return back()->with('success', 'Questions générées avec succès.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, GeneratedQuestion $generation): RedirectResponse
    {
        if ($generation->concept->user_id !== auth()->id()) {
            abort(403);
        }

        $generation->delete();

        return back()->with('success', 'Génération supprimée.');
    }
}