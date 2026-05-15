<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Http\Requests\StoreDomainRequest;
use App\Http\Requests\UpdateDomainRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DomainController extends Controller
{
    public function index(): View
    {
        $domains = auth()->user()->domains()->withCount('concepts')->get();
        return view('domains.index', compact('domains'));
    }

    public function create(): View
    {
        return view('domains.create');
    }

    public function store(StoreDomainRequest $request): RedirectResponse
    {
        auth()->user()->domains()->create($request->validated());

        return redirect()->route('domains.index')->with('success', 'Domaine créé.');
    }

    public function show(Domain $domain): View
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }
        return view('domains.show', compact('domain'));
    }

    public function edit(Domain $domain): View
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }
        return view('domains.edit', compact('domain'));
    }

    public function update(UpdateDomainRequest $request, Domain $domain): RedirectResponse
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }

        $domain->update($request->validated());

        return redirect()->route('domains.index')->with('success', 'Domaine modifié.');
    }

    public function destroy(Domain $domain): RedirectResponse
    {
        if ($domain->user_id !== auth()->id()) {
            abort(403);
        }
        $domain->delete();

        return redirect()->route('domains.index')->with('success', 'Domaine supprimé.');
    }
}