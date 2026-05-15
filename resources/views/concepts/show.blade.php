<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __($concept->title) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex items-center gap-2 mb-4">
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $concept->statusColor() }}">
                        {{ $concept->statusLabel() }}
                    </span>
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $concept->difficultyColor() }}">
                        {{ $concept->difficultyLabel() }}
                    </span>
                </div>

                <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $concept->title }}</h3>
                
                <div class="prose max-w-none text-gray-600">
                    {!! nl2br(e($concept->explanation)) !!}
                </div>

                <div class="flex items-center gap-4 mt-6 pt-4 border-t">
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Questions d'entretien</h3>
                    <form action="{{ route('questions.generate', [$domain, $concept]) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                            Générer des questions
                        </button>
                    </form>
                </div>

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                @if($concept->generatedQuestions->isEmpty())
                    <p class="text-gray-500 text-sm">Aucune question générée.</p>
                @else
                    <div class="space-y-4">
                        @foreach($concept->generatedQuestions->sortByDesc('created_at') as $generation)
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
                                        <li class="text-sm text-gray-700">
                                            @if(is_array($question))
                                                {{ json_encode($question) }}
                                            @else
                                                {{ $question }}
                                            @endif
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <a href="{{ route('domains.concepts.index', $domain) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                ← Retour à la liste
            </a>
        </div>
    </div>
</x-app-layout>