<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Concepts Archivés') }}
            </h2>
            <a href="{{ route('domains.concepts.index', $domain) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                Retour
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

            @forelse($concepts as $concept)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-4 opacity-75">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $concept->title }}</h3>
                        <span class="text-xs text-gray-500">
                            Archivé le {{ $concept->deleted_at->format('d/m/Y') }}
                        </span>
                    </div>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $concept->explanation }}</p>

                    <form action="{{ route('domains.concepts.restore', [$domain, $concept->id]) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-green-600 hover:text-green-800 text-sm">
                            Restaurer
                        </button>
                    </form>
                </div>
            @empty
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                    <p class="text-gray-500">Aucun concept archivé.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>