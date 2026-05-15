<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nouveau Concept') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('domains.concepts.store', $domain) }}">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Titre')" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('title')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="explanation" :value="__('Explication')" />
                        <textarea id="explanation" name="explanation" rows="6" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required></textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('explanation')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="difficulty" :value="__('Difficulté')" />
                        <select id="difficulty" name="difficulty" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="junior">Junior</option>
                            <option value="mid">Mid</option>
                            <option value="senior">Senior</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('difficulty')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="status" :value="__('Statut')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                            <option value="to_review">À revoir</option>
                            <option value="in_progress">En cours</option>
                            <option value="mastered">Maîtrisé</option>
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('status')" />
                    </div>

                    <div class="flex gap-4">
                        <a href="{{ route('domains.concepts.index', $domain) }}" class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                            Annuler
                        </a>
                        <x-primary-button>{{ __('Créer') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>