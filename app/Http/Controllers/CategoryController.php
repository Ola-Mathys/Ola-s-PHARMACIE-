<?php
 
namespace App\Http\Controllers;
 
use App\Models\Category;
use Illuminate\Http\Request;
 
class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('medicaments')->orderBy('nom')->paginate(15);
 
        return view('categories.index', compact('categories'));
    }
 
    public function create()
    {
        return view('categories.create');
    }
 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:categories,nom'],
            'description' => ['nullable', 'string'],
        ]);
 
        Category::create($validated);
 
        return redirect()->route('categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }
 
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }
 
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:categories,nom,'.$category->id],
            'description' => ['nullable', 'string'],
        ]);
 
        $category->update($validated);
 
        return redirect()->route('categories.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }
 
    public function destroy(Category $category)
    {
        if ($category->medicaments()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Impossible de supprimer : des médicaments sont liés à cette catégorie.');
        }
 
        $category->delete();
 
        return redirect()->route('categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}
