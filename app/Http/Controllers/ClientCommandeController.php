<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\CommandeDetail;
use App\Models\Client;
use App\Models\Medicament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ClientCommandeController extends Controller
{
    /**
     * Afficher la liste des commandes du client
     */
    public function index()
    {
        $user = Auth::user();
        $client = $this->getOrCreateClient($user);
        $commandes = Commande::where('client_id', $client->id)
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('client.commandes.index', compact('commandes'));
    }

    /**
     * Afficher le formulaire de création de commande (panier)
     */
    public function create()
    {
        $user = Auth::user();
        $this->getOrCreateClient($user); // S'assurer que le client existe

        $medicaments = Medicament::where('quantite_stock', '>', 0)
                                ->where('date_peremption', '>', now())
                                ->orderBy('nom')
                                ->get();

        $cart = session()->get('client_cart', []);

        return view('client.commandes.create', compact('medicaments', 'cart'));
        // ✅ dd(session('client_cart'));  <- SUPPRIMÉ
    }

    /**
     * Enregistrer la commande (valider le panier)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $client = $this->getOrCreateClient($user);

        $cart = session()->get('client_cart', []);
        if (empty($cart)) {
            return redirect()->route('client.commandes.create')
                             ->with('error', 'Votre panier est vide.');
        }

        DB::beginTransaction();
        try {
            $total_ht = 0;
            $items = [];

            foreach ($cart as $id => $qty) {
                $medicament = Medicament::findOrFail($id);
                if ($medicament->quantite_stock < $qty) {
                    throw new \Exception("Stock insuffisant pour {$medicament->nom}");
                }
                $total = $medicament->prix_vente * $qty;
                $total_ht += $total;
                $items[] = [
                    'medicament_id' => $medicament->id,
                    'quantite' => $qty,
                    'prix_unitaire' => $medicament->prix_vente,
                    'total' => $total,
                ];
                $medicament->quantite_stock -= $qty;
                $medicament->save();
            }

            $tva = $total_ht * 0.18;
            $total_ttc = $total_ht + $tva;

            $commande = Commande::create([
                'numero_commande' => 'CMD-CLI-' . date('Ymd') . '-' . str_pad(Commande::count() + 1, 4, '0', STR_PAD_LEFT),
                'client_id' => $client->id,
                'date_commande' => now(),
                'total_ht' => $total_ht,
                'tva' => $tva,
                'total_ttc' => $total_ttc,
                'statut' => 'en_attente',
                'commentaire' => null,
                'user_id' => $user->id,
            ]);

            foreach ($items as $item) {
                $item['commande_id'] = $commande->id;
                CommandeDetail::create($item);
            }

            session()->forget('client_cart');

            DB::commit();

            return redirect()->route('client.commandes.index')
                             ->with('success', "Commande {$commande->numero_commande} enregistrée.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('client.commandes.create')
                             ->with('error', $e->getMessage());
        }
    }

    /**
     * Afficher le détail d'une commande
     */
    public function show($id)
    {
        $user = Auth::user();
        $client = $this->getOrCreateClient($user);

        $commande = Commande::where('client_id', $client->id)
                            ->with('details.medicament')
                            ->findOrFail($id);

        return view('client.commandes.show', compact('commande'));
    }

    /**
     * Ajouter un médicament au panier
     */
    public function ajouterPanier(Request $request)
    {
        $id = $request->input('medicament_id');
        $qty = $request->input('quantite', 1);

        $cart = session()->get('client_cart', []);
        if (isset($cart[$id])) {
            $cart[$id] += $qty;
        } else {
            $cart[$id] = $qty;
        }
        session()->put('client_cart', $cart);
        session()->save(); // ← FORCER l’écriture

        return redirect()->route('client.commandes.create')
                         ->with('success', 'Médicament ajouté au panier.');
    }

    /**
     * Retirer un médicament du panier
     */
    public function retirerPanier(Request $request)
    {
        $id = $request->input('medicament_id');
        $cart = session()->get('client_cart', []);
        unset($cart[$id]);
        session()->put('client_cart', $cart);
        session()->save();

        return redirect()->route('client.commandes.create')
                         ->with('success', 'Médicament retiré du panier.');
    }

    /**
     * Vider le panier
     */
    public function viderPanier()
    {
        session()->forget('client_cart');
        return redirect()->route('client.commandes.create')
                         ->with('success', 'Panier vidé.');
    }

    /**
     * Ajouter plusieurs médicaments au panier en une seule fois
     */
    public function ajouterMultiple(Request $request)
    {
        $quantites = $request->input('quantites', []);

        if (empty($quantites)) {
            return redirect()->route('client.commandes.create')
                             ->with('error', 'Aucune quantité sélectionnée.');
        }

        $cart = session()->get('client_cart', []);
        foreach ($quantites as $id => $qty) {
            $qty = intval($qty);
            if ($qty > 0) {
                if (isset($cart[$id])) {
                    $cart[$id] += $qty;
                } else {
                    $cart[$id] = $qty;
                }
            }
        }
        session()->put('client_cart', $cart);
        session()->save();

        return redirect()->route('client.commandes.create')
                         ->with('success', 'Médicaments ajoutés au panier.');
    }

    /**
     * Obtenir ou créer la fiche client pour l'utilisateur connecté
     */
    private function getOrCreateClient($user)
    {
        if ($user->client) {
            return $user->client;
        }

        // Créer un client par défaut
        $client = Client::create([
            'nom' => $user->name,
            'prenom' => 'Client',
            'email' => $user->email,
            'telephone' => '0000000000',
            'adresse' => 'Adresse non renseignée',
            'est_fidele' => false,
            'points_fidelite' => 0,
        ]);

        $user->client_id = $client->id;
        $user->save();
        $user->refresh();

        return $client;
    }

    public function showPaiement($id)
    {
        $user = Auth::user();
        $client = $this->getOrCreateClient($user);
        $commande = Commande::where('client_id', $client->id)->findOrFail($id);

        // Vérifier que la commande est dans un état où on peut payer (en attente de paiement)
        if ($commande->statut_paiement == 'paye') {
            return redirect()->route('client.commandes.show', $commande)->with('error', 'Cette commande est déjà payée.');
        }

        return view('client.commandes.paiement', compact('commande'));
    }

    public function effectuerPaiement(Request $request, $id)
    {
        $user = Auth::user();
        $client = $this->getOrCreateClient($user);
        $commande = Commande::where('client_id', $client->id)->findOrFail($id);

        if ($commande->statut_paiement == 'paye') {
            return back()->with('error', 'Cette commande est déjà payée.');
        }

        $request->validate([
            'mode_paiement' => 'required|in:carte,mobile_money',
        ]);

        // Simuler le paiement (ici, on marque juste comme payé)
        $commande->statut_paiement = 'paye';
        $commande->date_paiement = now();
        $commande->reference_paiement = 'PAY-' . strtoupper(uniqid());
        $commande->save();

        // On peut aussi changer le statut global de la commande (par exemple, passer en "validee" ou "livree" ou laisser en attente)
        // Ici, on laisse le statut inchangé pour que l'admin puisse gérer la suite.

        return redirect()->route('client.commandes.show', $commande)
                     ->with('success', 'Paiement effectué avec succès ! Référence : ' . $commande->reference_paiement);
    }
}