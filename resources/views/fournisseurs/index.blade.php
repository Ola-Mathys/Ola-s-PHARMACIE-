@extends('layouts.app')

@section('page-title', 'Gestion des fournisseurs')
@section('page-subtitle', 'Liste des fournisseurs')

@section('content')
<div class="card">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800">Fournisseurs</h2>
        <a href="{{ route('fournisseurs.create') }}" class="btn-primary"><i class="fas fa-plus"></i> Nouveau fournisseur</a>
    </div>

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Contact</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fournisseurs as $f)
                <tr>
                    <td class="font-medium">{{ $f->nom }}</td>
                    <td>{{ $f->contact }}</td>
                    <td>{{ $f->telephone }}</td>
                    <td>{{ $f->email }}</td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('fournisseurs.edit', $f) }}" class="text-blue-600 hover:text-blue-800"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('fournisseurs.destroy', $f) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce fournisseur ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        <i class="fas fa-truck text-4xl block mb-2"></i>
                        Aucun fournisseur enregistré.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $fournisseurs->links() }}</div>
</div>
@endsection