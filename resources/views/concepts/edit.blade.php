<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier le Concept') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('domains.concepts.update', [$domain, $concept]) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Titre')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" value="{{ old('title', $concept->title) }}" required />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="explanation" :value="__('Explication')" />
                        <textarea id="explanation" name="explanation" rows="6" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>{{ old('explanation', $concept->explanation) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('explanation')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="difficulty" :value="__('Difficulté')" />
                        <select id="difficulty" name="difficulty" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="junior" {{ $concept->difficulty === 'junior' ? 'selected' : '' }}>Junior</option>
                            <option value="mid" {{ $concept->difficulty === 'mid' ? 'selected' : '' }}>Mid</option>
                            <option value="senior" {{ $concept->difficulty === 'senior' ? 'selected' : '' }}>Senior</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('difficulty')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="status" :value="__('Statut')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="to_review" {{ $concept->status === 'to_review' ? 'selected' : '' }}>À revoir</option>
                            <option value="in_progress" {{ $concept->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                            <option value="mastered" {{ $concept->status === 'mastered' ? 'selected' : '' }}>Maîtrisé</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('domains.concepts.show', [$domain, $concept]) }}" class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                            Annuler
                        </a>
                        <x-primary-button>{{ __('Enregistrer') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>