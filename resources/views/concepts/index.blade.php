<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __($domain->name) }}
            </h2>
            <a href="{{ route('domains.concepts.archived', $domain) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Archives
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <a href="{{ route('domains.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                    ← Retour aux domaines
                </a>
                <a href="{{ route('domains.concepts.create', $domain) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    + Nouveau concept
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 mb-6">
                <form method="GET" action="{{ route('domains.concepts.index', $domain) }}" class="flex gap-4 items-center">
                    <select name="status" onchange="this.form.submit()" class="border-gray-300 rounded-lg text-sm">
                        <option value="">Tous les statuts</option>
                        <option value="to_review" {{ request('status') == 'to_review' ? 'selected' : '' }}>À revoir</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>En cours</option>
                        <option value="mastered" {{ request('status') == 'mastered' ? 'selected' : '' }}>Maîtrisé</option>
                    </select>
                    <select name="difficulty" onchange="this.form.submit()" class="border-gray-300 rounded-lg text-sm">
                        <option value="">Toutes les difficultés</option>
                        <option value="junior" {{ request('difficulty') == 'junior' ? 'selected' : '' }}>Junior</option>
                        <option value="mid" {{ request('difficulty') == 'mid' ? 'selected' : '' }}>Mid</option>
                        <option value="senior" {{ request('difficulty') == 'senior' ? 'selected' : '' }}>Senior</option>
                    </select>
                    @if(request('status') || request('difficulty'))
                        <a href="{{ route('domains.concepts.index', $domain) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                            Effacer
                        </a>
                    @endif
                </form>
            </div>

            @forelse($concepts as $concept)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $concept->title }}</h3>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $concept->statusColor() }}">
                                {{ $concept->statusLabel() }}
                            </span>
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $concept->difficultyColor() }}">
                                {{ $concept->difficultyLabel() }}
                            </span>
                        </div>
                    </div>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $concept->explanation }}</p>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('domains.concepts.show', [$domain, $concept]) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Voir le détail →
                        </a>
                        <div class="flex items-center gap-4">
                            <select 
                                class="status-select text-sm border-gray-300 rounded-lg"
                                data-domain-id="{{ $domain->id }}"
                                data-concept-id="{{ $concept->id }}"
                            >
                                <option value="to_review" {{ $concept->status === 'to_review' ? 'selected' : '' }}>À revoir</option>
                                <option value="in_progress" {{ $concept->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                                <option value="mastered" {{ $concept->status === 'mastered' ? 'selected' : '' }}>Maîtrisé</option>
                            </select>
                            <a href="{{ route('domains.concepts.edit', [$domain, $concept]) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                Modifier
                            </a>
                            <form action="{{ route('domains.concepts.destroy', [$domain, $concept]) }}" method="POST" class="inline" onsubmit="return confirm('Archiver ce concept ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                    Archiver
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">Aucun concept. Créez votre premier concept.</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', async function() {
                const domainId = this.dataset.domainId;
                const conceptId = this.dataset.conceptId;
                const status = this.value;

                try {
                    const response = await fetch(`/domains/${domainId}/concepts/${conceptId}/status`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ status })
                    });

                    if (response.ok) {
                        const data = await response.json();
                        const badge = this.parentElement.querySelector('span');
                        badge.className = `px-2 py-1 rounded-full text-xs font-medium ${data.statusColor}`;
                        badge.textContent = data.statusLabel;
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Erreur lors de la mise à jour du statut');
                }
            });
        });
    </script>
</x-app-layout>