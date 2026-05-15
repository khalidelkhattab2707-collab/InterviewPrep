<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mes Domaines') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-end mb-6">
                <a href="{{ route('domains.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    + Nouveau domaine
                </a>
            </div>

            @if($domains->isEmpty())
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">Aucun domaine. Créez votre premier domaine.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($domains as $domain)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $domain->name }}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: {{ $domain->color }}20; color: {{ $domain->color }};">
                                    {{ $domain->color }}
                                </span>
                            </div>

                            <div class="mb-4">
                                <div class="flex justify-between text-sm text-gray-500 mb-1">
                                    <span>Progression</span>
                                    <span>{{ $domain->masteredConceptsCount() }}/{{ $domain->concepts_count }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    @php $progress = $domain->concepts_count > 0 ? ($domain->masteredConceptsCount() / $domain->concepts_count) * 100 : 0; @endphp
                                    <div class="h-2 rounded-full" style="width: {{ $progress }}%; background-color: {{ $domain->color }};"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <a href="{{ route('domains.concepts.index', $domain) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    Voir les concepts →
                                </a>
                                <div class="flex gap-2">
                                    <a href="{{ route('domains.edit', $domain) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                        Modifier
                                    </a>
                                    <form action="{{ route('domains.destroy', $domain) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce domaine ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                            Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>