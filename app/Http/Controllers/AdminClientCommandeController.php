<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Mail\FactureMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminClientCommandeController extends Controller
{
    /**
     * Liste des commandes clients
     */
    public function index()
    {
        $commandes = Commande::whereNotNull('client_id')
                            ->with('client')
                            ->orderBy('created_at', 'desc')
                            ->paginate(15);

        return view('admin.commandes.index', compact('commandes'));
    }

    /**
     * Détail d'une commande client
     */
    public function show($id)
    {
        $commande = Commande::whereNotNull('client_id')
                            ->with(['client', 'details.medicament'])
                            ->findOrFail($id);

        return view('admin.commandes.show', compact('commande'));
    }

    /**
     * Valider une commande (statut -> validee)
     */
    public function valider($id)
    {
        $commande = Commande::whereNotNull('client_id')->findOrFail($id);

        if ($commande->statut !== 'en_attente') {
            return back()->with('error', 'Seules les commandes en attente peuvent être validées.');
        }

        $commande->statut = 'validee';
        $commande->save();

        return redirect()->route('admin.commandes.show', $commande)
                         ->with('success', 'Commande validée avec succès.');
    }

    /**
     * Envoyer la commande au fournisseur (statut -> envoyee_fournisseur)
     */
    public function envoyerFournisseur($id)
    {
        $commande = Commande::whereNotNull('client_id')->findOrFail($id);

        if ($commande->statut !== 'validee') {
            return back()->with('error', 'La commande doit être validée avant d\'être envoyée au fournisseur.');
        }

        $commande->statut = 'envoyee_fournisseur';
        $commande->save();

        // Ici, vous pouvez ajouter une notification ou un email au fournisseur
        // (à implémenter)

        return redirect()->route('admin.commandes.show', $commande)
                         ->with('success', 'Commande envoyée au fournisseur.');
    }

    /**
     * Marquer comme livrée (statut -> livree)
     */
    public function livrer($id)
    {
        $commande = Commande::whereNotNull('client_id')->findOrFail($id);

        if ($commande->statut !== 'envoyee_fournisseur') {
            return back()->with('error', 'La commande doit être envoyée au fournisseur avant d\'être livrée.');
        }

        $commande->statut = 'livree';
        $commande->save();

        return redirect()->route('admin.commandes.show', $commande)
                         ->with('success', 'Commande marquée comme livrée.');
    }

    /**
     * Envoyer la facture par email au client
     */
    public function envoyerFacture($id)
    {
        $commande = Commande::whereNotNull('client_id')
                            ->with(['client', 'details.medicament'])
                            ->findOrFail($id);

        $client = $commande->client;
        if (!$client || !$client->email) {
            return back()->with('error', 'Ce client n\'a pas d\'email enregistré.');
        }

        try {
            // Générer le PDF de la facture
            $pdf = Pdf::loadView('admin.commandes.facture_pdf', compact('commande'));

            // Envoyer l'email
            Mail::send([], [], function ($message) use ($client, $pdf, $commande) {
                $message->to($client->email)
                        ->subject('Facture N° ' . $commande->numero_commande)
                        ->attachData($pdf->output(), 'facture-'.$commande->numero_commande.'.pdf', [
                            'mime' => 'application/pdf',
                        ])
                        ->html("Bonjour,<br><br>Veuillez trouver ci-joint votre facture N° {$commande->numero_commande}.<br><br>Cordialement,<br>Ola's PHARMACIE");
            });

            return redirect()->route('admin.commandes.show', $commande)
                             ->with('success', 'Facture envoyée par email à ' . $client->email);

        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'envoi de la facture : ' . $e->getMessage());
        }
    }

    /**
     * Télécharger la facture en PDF
     */
    public function telechargerFacture($id)
    {
        $commande = Commande::whereNotNull('client_id')
                            ->with(['client', 'details.medicament'])
                            ->findOrFail($id);

        $pdf = Pdf::loadView('admin.commandes.facture_pdf', compact('commande'));
        return $pdf->download('facture-'.$commande->numero_commande.'.pdf');
    }
}