<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Afficher la page de connexion.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Gérer une requête d'authentification entrante.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = auth()->user();

        // Rediriger en fonction du rôle
        return $this->authenticated($request, $user);
    }

    /**
     * Rediriger l'utilisateur en fonction de son rôle.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->role === 'client') {
            return redirect()->route('client.dashboard');
        } elseif ($user->role === 'fournisseur') {
            return redirect()->route('fournisseur.dashboard');
        } elseif (in_array($user->role, ['admin', 'pharmacien', 'stagiaire'])) {
            return redirect()->route('dashboard');
        }

        return redirect('/');
    }

    /**
     * Déconnecter l'utilisateur.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}