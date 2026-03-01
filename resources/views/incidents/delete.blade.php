@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Supprimer incident</h1>

<div class="bg-white rounded-lg shadow p-6">
    <div class="grid grid-cols-2 gap-4 mb-4">
        <div class="font-medium">Id</div>
        <div>{{ $incident->IncidentId }}</div>
        
        <div class="font-medium">Titre</div>
        <div>{{ $incident->Titre }}</div>
        
        <div class="font-medium">Description</div>
        <div>{{ $incident->Description ?: 'Aucune description' }}</div>
        
        <div class="font-medium">Gravité</div>
        <div>
            @switch($incident->Gravite)
                @case(1) Mineur @break
                @case(2) Majeur @break
                @case(3) Critique @break
            @endswitch
        </div>
        
        <div class="font-medium">Statut</div>
        <div>
            @switch($incident->Statut)
                @case(1) Ouvert @break
                @case(2) En cours @break
                @case(3) Résolu @break
            @endswitch
        </div>
        
        <div class="font-medium">Date de création (UTC)</div>
        <div>{{ $incident->DateCreation }}</div>
    </div>
    
    <div class="mt-6 flex gap-4">
        <form action="{{ route('incidents.destroy', $incident->IncidentId) }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Supprimer
            </button>
        </form>
        <a href="{{ route('incidents.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Annuler
        </a>
    </div>
</div>
@endsection
