<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mesure;
use App\Models\Client;

class MesureController extends Controller
{
    public function index()
    {
        $mesures = Mesure::with('client')->latest()->paginate(10);
        return view('mesures.index', compact('mesures'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('mesures.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required|string',
            'tour_poitrine' => 'required|numeric',
            'tour_taille' => 'required|numeric',
            'tour_hanches' => 'required|numeric',
            'longueur_epaule' => 'required|numeric',
            'longueur_bras' => 'required|numeric',
            'tour_bras' => 'required|numeric',
            'longueur_pantalon' => 'required|numeric',
            'tour_cuisse' => 'required|numeric',
            'tour_genou' => 'required|numeric',
            'tour_cheville' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        Mesure::create($validated);

        return redirect()->route('mesures.index')->with('success', 'Mesure enregistrée !');
    }

    public function edit(Mesure $mesure)
    {
        $clients = Client::all();
        return view('mesures.edit', compact('mesure', 'clients'));
    }

    public function update(Request $request, Mesure $mesure)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type' => 'required|string',
            'tour_poitrine' => 'required|numeric',
            'tour_taille' => 'required|numeric',
            'tour_hanches' => 'required|numeric',
            'longueur_epaule' => 'required|numeric',
            'longueur_bras' => 'required|numeric',
            'tour_bras' => 'required|numeric',
            'longueur_pantalon' => 'required|numeric',
            'tour_cuisse' => 'required|numeric',
            'tour_genou' => 'required|numeric',
            'tour_cheville' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        $mesure->update($validated);

        return redirect()->route('mesures.index')->with('success', 'Mesure mise à jour !');
    }
    public function show($id)
{
    $mesure = \App\Models\Mesure::findOrFail($id);
    return view('mesures.show', compact('mesure'));
}


    public function destroy(Mesure $mesure)
    {
        $mesure->delete();
        return redirect()->route('mesures.index')->with('success', 'Mesure supprimée !');
    }
}
