<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use App\Exports\ClientsExport;
use Maatwebsite\Excel\Facades\Excel;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('nom')->paginate(15);
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|unique:clients',
            'telephone' => 'required|string|max:20',
            'adresse'   => 'nullable|string',
            'date_naissance' => 'nullable|date',
            'est_fidele' => 'boolean',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')
                         ->with('success', 'Client ajouté avec succès !');
    }

    public function show($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.show', compact('client'));
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|unique:clients,email,' . $client->id,
            'telephone' => 'required|string|max:20',
            'adresse'   => 'nullable|string',
            'date_naissance' => 'nullable|date',
            'est_fidele' => 'boolean',
        ]);

        $client->update($request->all());

        return redirect()->route('clients.index')
                         ->with('success', 'Client modifié avec succès !');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return redirect()->route('clients.index')
                         ->with('success', 'Client supprimé !');
    }

    public function search(Request $request)
    {
        $query = Client::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('nom', 'LIKE', "%{$q}%")
                    ->orWhere('prenom', 'LIKE', "%{$q}%")
                    ->orWhere('email', 'LIKE', "%{$q}%")
                    ->orWhere('telephone', 'LIKE', "%{$q}%");
            });
        }

        if ($request->filled('fidele')) {
            $query->where('est_fidele', $request->fidele);
        }

        $sort = $request->get('sort', 'nom');
        $query->orderBy($sort);

        $clients = $query->paginate(15)->appends($request->all());

        return view('clients.index', compact('clients'));
    }

    // ✅ EXPORT EXCEL
    public function exportExcel()
    {
        return Excel::download(new ClientsExport, 'clients.xlsx');
    }
}