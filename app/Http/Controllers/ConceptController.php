<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Concept;
use App\Http\Requests\StoreConceptRequest;
use App\Http\Requests\UpdateConceptRequest;
use App\Http\Requests\UpdateConceptStatusRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class ConceptController extends Controller
{
    public function index(Domain $domain): View
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }

        $query = $domain->concepts();

        if (request()->has('status') && in_array(request('status'), ['to_review', 'in_progress', 'mastered'])) {
            $query->where('status', request('status'));
        }

        if (request()->has('difficulty') && in_array(request('difficulty'), ['junior', 'mid', 'senior'])) {
            $query->where('difficulty', request('difficulty'));
        }

        $concepts = $query->orderBy('created_at', 'desc')->get();

        return view('concepts.index', compact('domain', 'concepts'));
    }

    public function create(Domain $domain): View
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }
        return view('concepts.create', compact('domain'));
    }

    public function store(StoreConceptRequest $request, Domain $domain): RedirectResponse
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }

        $domain->concepts()->create(array_merge($request->validated(), [
            'user_id' => auth()->id(),
        ]));

        return redirect()->route('domains.concepts.index', $domain)->with('success', 'Concept créé.');
    }

    public function show(Domain $domain, Concept $concept): View
    {
        if ($concept->user_id !== auth()->id()) {
            abort(403);
        }
        $concept->load('generatedQuestions');
        return view('concepts.show', compact('domain', 'concept'));
    }

    public function edit(Domain $domain, Concept $concept): View
    {
        if ($concept->user_id !== auth()->id()) {
            abort(403);
        }
        return view('concepts.edit', compact('domain', 'concept'));
    }

    public function update(UpdateConceptRequest $request, Domain $domain, Concept $concept): RedirectResponse
    {
        if ($concept->user_id !== auth()->id()) {
            abort(403);
        }

        $concept->update($request->validated());

        return redirect()->route('domains.concepts.show', [$domain, $concept])->with('success', 'Concept modifié.');
    }

    public function destroy(Domain $domain, Concept $concept): RedirectResponse
    {
        if ($concept->user_id !== auth()->id()) {
            abort(403);
        }

        $concept->delete();

        return redirect()->route('domains.concepts.index', $domain)->with('success', 'Concept archivé.');
    }

    public function updateStatus(UpdateConceptStatusRequest $request, Domain $domain, Concept $concept): JsonResponse
    {
        if ($concept->user_id !== auth()->id()) {
            abort(403);
        }

        $concept->update(['status' => $request->validated('status')]);

        return response()->json([
            'success' => true,
            'status' => $concept->status,
            'statusLabel' => $concept->statusLabel(),
            'statusColor' => $concept->statusColor(),
        ]);
    }

    public function archived(Domain $domain): View
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }
        $concepts = $domain->concepts()->onlyTrashed()->get();
        return view('concepts.archived', compact('domain', 'concepts'));
    }

    public function restore(Domain $domain, int $conceptId): RedirectResponse
    {
        $concept = Concept::withTrashed()->findOrFail($conceptId);
        
        if ($concept->user_id !== auth()->id()) {
            abort(403);
        }

        $concept->restore();

        return redirect()->route('domains.concepts.index', $domain)->with('success', 'Concept restauré.');
    }
}