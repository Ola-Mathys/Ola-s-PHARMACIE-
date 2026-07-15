<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $client = $user->client;
        return view('client.profile.index', compact('user', 'client'));
    }

    public function edit()
    {
        $user = Auth::user();
        $client = $user->client;
        return view('client.profile.edit', compact('user', 'client'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $client = $user->client;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        $client->nom = $request->nom;
        $client->prenom = $request->prenom;
        $client->telephone = $request->telephone;
        $client->adresse = $request->adresse;
        $client->save();

        return redirect()->route('client.profile.index')
                         ->with('success', 'Profil mis à jour avec succès.');
    }
}