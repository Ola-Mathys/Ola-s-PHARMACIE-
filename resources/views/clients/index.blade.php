@extends('layouts.app')

@section('page-title', 'Gestion des clients')
@section('page-subtitle', 'Liste des clients enregistrés')

@section('content')
<div class="card">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form action="{{ route('clients.search') }}" method="GET" class="flex items-center gap-2">
            <input type="text" name="q" placeholder="🔍 Rechercher..." value="{{ request('q') }}" class="w-64 px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="btn-primary">Filtrer</button>
        </form>
        <a href="{{ route('clients.create') }}" class="btn-primary"><i class="fas fa-plus"></i> Nouveau client</a>
    </div>

    @if(session('success'))
        <div class="alert-success"><i class="fas fa-check-circle mr-2"></i> {{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Fidèle</th>
                    <th>Points</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clients as $client)
                <tr>
                    <td class="font-medium">{{ $client->nom_complet }}</td>
                    <td>{{ $client->email }}</td>
                    <td>{{ $client->telephone }}</td>
                    <td>
                        @if($client->est_fidele)
                            <span class="badge badge-success"><i class="fas fa-star"></i> Oui</span>
                        @else
                            <span class="badge badge-warning">Non</span>
                        @endif
                    </td>
                    <td>{{ $client->points_fidelite }}</td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('clients.edit', $client) }}" class="text-blue-600 hover:text-blue-800" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce client ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-users text-4xl block mb-2"></i>
                        Aucun client enregistré.
                        <a href="{{ route('clients.create') }}" class="text-blue-600 hover:underline block mt-1">Ajoutez-en un !</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $clients->links() }}</div>
</div>
@endsection