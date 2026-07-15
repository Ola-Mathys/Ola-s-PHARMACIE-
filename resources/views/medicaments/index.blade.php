@extends('layouts.app')

@section('page-title', 'Gestion des médicaments')
@section('page-subtitle', 'Liste complète des médicaments en stock')

@section('content')
<div class="card">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <!-- Formulaire de recherche avec filtres -->
        <form action="{{ route('medicaments.search') }}" method="GET" class="w-full flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 mb-1">Rechercher</label>
                <input type="text" name="q" placeholder="🔍 Nom, code, catégorie..." 
                       value="{{ request('q') }}" 
                       class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-600">
                    <input type="checkbox" name="stock_faible" value="on" {{ request('stock_faible') ? 'checked' : '' }}>
                    Stock faible
                </label>
            </div>

            <div class="flex items-center gap-2">
                <label class="text-sm font-medium text-gray-600">
                    <input type="checkbox" name="perimes" value="on" {{ request('perimes') ? 'checked' : '' }}>
                    Périmés
                </label>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Fournisseur</label>
                <select name="fournisseur_id" class="px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500">
                    <option value="">Tous</option>
                    @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}" {{ request('fournisseur_id') == $f->id ? 'selected' : '' }}>{{ $f->nom }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-primary h-10">
                <i class="fas fa-filter mr-1"></i> Filtrer
            </button>

            <a href="{{ route('medicaments.index') }}" class="btn-outline h-10">
                <i class="fas fa-times mr-1"></i> Réinitialiser
            </a>
        </form>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('medicaments.export.excel') }}" class="btn-success text-sm">
                <i class="fas fa-file-excel mr-1"></i> Excel
            </a>
            <a href="{{ route('medicaments.export.pdf') }}" class="btn-danger text-sm">
                <i class="fas fa-file-pdf mr-1"></i> PDF
            </a>
            <a href="{{ route('medicaments.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i> Nouveau
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table>
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Stock</th>
                    <th>Prix vente</th>
                    <th>Péremption</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicaments as $med)
                <tr>
                    <td><span class="font-mono text-sm">{{ $med->code }}</span></td>
                    <td class="font-medium">{{ $med->nom }}</td>
                    <td><span class="badge badge-info">{{ $med->categorie }}</span></td>
                    <td>
                        <span class="{{ $med->quantite_stock <= 10 ? 'text-red-600 font-bold' : '' }}">
                            {{ $med->quantite_stock }}
                        </span>
                        @if($med->quantite_stock <= 10)
                            <span class="badge badge-danger ml-1">⚠️</span>
                        @endif
                    </td>
                    <td>{{ number_format($med->prix_vente, 0, ',', ' ') }} CFA</td>
                    <td>
                        <span class="{{ $med->date_peremption < now() ? 'text-red-600 font-bold' : '' }}">
                            {{ $med->date_peremption->format('d/m/Y') }}
                        </span>
                        @if($med->date_peremption < now())
                            <span class="badge badge-danger ml-1">Périmé</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('medicaments.edit', $med) }}" class="text-blue-600 hover:text-blue-800" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('medicaments.destroy', $med) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce médicament ?')">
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
                    <td colspan="7" class="text-center py-8 text-gray-500">
                        <i class="fas fa-pills text-4xl block mb-2"></i>
                        Aucun médicament trouvé.
                        <a href="{{ route('medicaments.create') }}" class="text-blue-600 hover:underline block mt-1">Ajoutez-en un !</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $medicaments->links() }}</div>
</div>
@endsection