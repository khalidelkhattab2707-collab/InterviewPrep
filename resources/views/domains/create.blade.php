<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Nouveau domaine') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('domains.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom du domaine</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6" x-data="{ color: '{{ old('color', '#3B82F6') }}' }">
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Couleur</label>
                        <div class="flex gap-2">
                            <input type="color" x-model="color" name="color" id="color" required
                                class="h-10 w-20 rounded-md border-gray-300 cursor-pointer @error('color') border-red-500 @enderror">
                            <input type="text" x-model="color" id="color_text" value="{{ old('color', '#3B82F6') }}" required
                                placeholder="#3B82F6" pattern="^#[0-9A-Fa-f]{6}$"
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 @error('color') border-red-500 @enderror">
                        </div>
                        @error('color')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('domains.index') }}" class="text-blue-600 hover:text-blue-800 px-4 py-2">
                            Annuler
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                            Créer le domaine
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>