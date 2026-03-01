@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Modifier l'incident</h1>

<div class="bg-white rounded-lg shadow p-6">
    <form action="{{ route('incidents.update', $incident->IncidentId) }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="titre" class="block font-medium mb-2">Titre *</label>
            <input type="text" name="titre" id="titre" value="{{ old('titre', $incident->Titre) }}" 
                   class="w-full border rounded px-3 py-2 @error('titre') border-red-500 @enderror">
            @error('titre')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block font-medium mb-2">Description</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full border rounded px-3 py-2">{{ old('description', $incident->Description) }}</textarea>
        </div>

        <div class="mb-4">
            <label for="gravite" class="block font-medium mb-2">Gravité *</label>
            <select name="gravite" id="gravite" class="w-full border rounded px-3 py-2 @error('gravite') border-red-500 @enderror">
                <option value="">Sélectionnez...</option>
                <option value="1" {{ (old('gravite', $incident->Gravite) == 1) ? 'selected' : '' }}>Mineur</option>
                <option value="2" {{ (old('gravite', $incident->Gravite) == 2) ? 'selected' : '' }}>Majeur</option>
                <option value="3" {{ (old('gravite', $incident->Gravite) == 3) ? 'selected' : '' }}>Critique</option>
            </select>
            @error('gravite')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="statut" class="block font-medium mb-2">Statut *</label>
            <select name="statut" id="statut" class="w-full border rounded px-3 py-2 @error('statut') border-red-500 @enderror">
                <option value="">Sélectionnez...</option>
                <option value="1" {{ (old('statut', $incident->Statut) == 1) ? 'selected' : '' }}>Ouvert</option>
                <option value="2" {{ (old('statut', $incident->Statut) == 2) ? 'selected' : '' }}>En cours</option>
                <option value="3" {{ (old('statut', $incident->Statut) == 3) ? 'selected' : '' }}>Résolu</option>
            </select>
            @error('statut')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Enregistrer
            </button>
            <a href="{{ route('incidents.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
