<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $domains = auth()->user()->domains()->withCount('concepts')->get();

        $totalConcepts = $domains->sum('concepts_count');

        $conceptsByStatus = ['to_review' => 0, 'in_progress' => 0, 'mastered' => 0];
        foreach ($domains as $domain) {
            foreach ($domain->concepts as $concept) {
                if (isset($conceptsByStatus[$concept->status])) {
                    $conceptsByStatus[$concept->status]++;
                }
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
            ->map(fn($c) => $c->load('domain'))
            ->sortByDesc('updated_at')
            ->take(5);

        return view('dashboard', compact(
            'domains', 'totalConcepts', 'conceptsByStatus', 
            'bestDomain', 'worstDomain', 'recentConcepts'
        ));
    }
}