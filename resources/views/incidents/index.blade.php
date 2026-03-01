@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Lister les incidents</h1>
    <a href="{{ route('incidents.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
        + Créer incident
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2">Id</th>
                <th class="px-4 py-2">Titre</th>
                <th class="px-4 py-2">Gravité</th>
                <th class="px-4 py-2">Statut</th>
                <th class="px-4 py-2">Date</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incidents as $incident)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $incident->IncidentId }}</td>
                <td class="px-4 py-2">{{ $incident->Titre }}</td>
                <td class="px-4 py-2">
                    @switch($incident->Gravite)
                        @case(1) Mineur @break
                        @case(2) Majeur @break
                        @case(3) Critique @break
                    @endswitch
                </td>
                <td class="px-4 py-2">
                    @switch($incident->Statut)
                        @case(1) Ouvert @break
                        @case(2) En cours @break
                        @case(3) Résolu @break
                    @endswitch
                </td>
                <td class="px-4 py-2">{{ $incident->DateCreation }}</td>
                <td class="px-4 py-2">
                    <a href="{{ route('incidents.show', $incident->IncidentId) }}" class="text-blue-500 hover:text-blue-700 mr-2">Détails</a>
                    <a href="{{ route('incidents.edit', $incident->IncidentId) }}" class="text-green-500 hover:text-green-700 mr-2">Modifier</a>
                    <a href="{{ route('incidents.delete', $incident->IncidentId) }}" class="text-red-500 hover:text-red-700">Supprimer</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-4 text-center">Aucun incident trouvé</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
