<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catégories</h2>
            <a href="{{ route('categories.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">
                + Nouvelle catégorie
            </a>
        </div>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
 
            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
 
            @if (session('error'))
                <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif
 
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Nom</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3">Médicaments</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($categories as $category)
                            <tr>
                                <td class="px-6 py-3 font-medium text-gray-800">{{ $category->nom }}</td>
                                <td class="px-6 py-3 text-gray-500">{{ $category->description ?? '—' }}</td>
                                <td class="px-6 py-3">{{ $category->medicaments_count }}</td>
                                <td class="px-6 py-3 text-right space-x-2">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="text-indigo-600 hover:underline">Modifier</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Supprimer cette catégorie ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-gray-400">Aucune catégorie pour l'instant.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
 
            <div class="mt-4">
                {{ $categories->links() }}
            </div>
 
        </div>
    </div>
</x-app-layout>
 <x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Médicaments</h2>
            <a href="{{ route('medicaments.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">
                + Nouveau médicament
            </a>
        </div>
    </x-slot>
 
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
 
            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif
 
            {{-- Barre de recherche et filtre --}}
            <form method="GET" class="mb-4 bg-white shadow-sm sm:rounded-lg p-4 flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Recherche</label>
                    <input type="text" name="recherche" value="{{ request('recherche') }}"
                           placeholder="Nom, DCI ou code-barre..."
                           class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                </div>
                <div class="min-w-[180px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Catégorie</label>
                    <select name="category_id" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="">Toutes</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-900">
                    Filtrer
                </button>
                @if(request('recherche') || request('category_id'))
                    <a href="{{ route('medicaments.index') }}" class="text-sm text-gray-500 hover:underline">Réinitialiser</a>
                @endif
            </form>
 
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">DCI / Dosage</th>
                            <th class="px-4 py-3">Catégorie</th>
                            <th class="px-4 py-3">Prix vente</th>
                            <th class="px-4 py-3">Stock</th>
                            <th class="px-4 py-3">Ordonnance</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($medicaments as $med)
                            <tr class="{{ !$med->actif ? 'opacity-50' : '' }}">
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $med->nom }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $med->dci }} {{ $med->dosage ? '· '.$med->dosage : '' }}</td>
                                <td class="px-4 py-3">{{ $med->category?->nom ?? '—' }}</td>
                                <td class="px-4 py-3">{{ number_format($med->prix_vente, 0, ',', ' ') }} FCFA</td>
                                <td class="px-4 py-3">
                                    <span class="{{ $med->en_alerte ? 'text-red-600 font-semibold' : 'text-gray-700' }}">
                                        {{ $med->stock_total }}
                                    </span>
                                    @if($med->en_alerte)
                                        <span class="text-xs text-red-500">(seuil {{ $med->seuil_alerte }})</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($med->ordonnance_requise)
                                        <span class="bg-orange-100 text-orange-700 px-2 py-0.5 rounded text-xs">Requise</span>
                                    @else
                                        <span class="text-gray-400 text-xs">Libre</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if($med->actif)
                                        <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs">Actif</span>
                                    @else
                                        <span class="bg-gray-200 text-gray-600 px-2 py-0.5 rounded text-xs">Inactif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('medicaments.edit', $med) }}" class="text-indigo-600 hover:underline">Modifier</a>
                                    <form action="{{ route('medicaments.destroy', $med) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Confirmer la suppression/désactivation ?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-400">Aucun médicament trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
 
            <div class="mt-4">
                {{ $medicaments->links() }}
            </div>
 
        </div>
    </div>
</x-app-layout>
 