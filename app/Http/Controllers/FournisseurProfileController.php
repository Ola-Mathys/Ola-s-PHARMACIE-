<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FournisseurProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $fournisseur = $user->fournisseur;
        return view('fournisseur.profile.index', compact('user', 'fournisseur'));
    }

    public function edit()
    {
        $user = Auth::user();
        $fournisseur = $user->fournisseur;
        return view('fournisseur.profile.edit', compact('user', 'fournisseur'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $fournisseur = $user->fournisseur;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nom' => 'required|string|max:255',
            'contact' => 'nullable|string|max:255',
            'telephone' => 'required|string|max:20',
            'adresse' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        $fournisseur->nom = $request->nom;
        $fournisseur->contact = $request->contact;
        $fournisseur->telephone = $request->telephone;
        $fournisseur->adresse = $request->adresse;
        $fournisseur->save();

        return redirect()->route('fournisseur.profile.index')
                         ->with('success', 'Profil mis à jour avec succès.');
    }
}