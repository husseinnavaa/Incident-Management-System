@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Gestion des incidents</h1>
    <p class="text-lg mb-4">Utilisez le menu Incidents.</p>
    <a href="{{ route('incidents.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Voir les incidents
    </a>
</div>
@endsection
