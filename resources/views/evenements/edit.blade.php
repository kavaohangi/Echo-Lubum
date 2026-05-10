@extends('layouts.app')

@section('title', 'Modifier un événement')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-semibold mb-4">Modifier l'événement</h1>

        <form action="/evenements/{{ $evenement->id }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700">Titre</label>
                <input type="text" name="titre" value="{{ old('titre', $evenement->titre) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                @error('titre')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" class="mt-1 block w-full rounded border-gray-300 shadow-sm">{{ old('description', $evenement->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Prix (€)</label>
                <input type="number" step="0.01" name="prix" value="{{ old('prix', $evenement->prix_entree) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                @error('prix')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Lieu</label>
                <input type="text" name="lieu" value="{{ old('lieu', $evenement->lieu) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                @error('lieu')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Date</label>
                <input type="date" name="date" value="{{ old('date', \Carbon\Carbon::parse($evenement->date_debut)->format('Y-m-d')) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm">
                @error('date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Mettre à jour</button>
                <a href="/evenements" class="text-sm text-gray-600">Annuler</a>
            </div>
        </form>
    </div>
@endsection
