<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reparation;
use App\Models\Vehicule;
use App\Models\Technicien;

class ReparationController extends Controller
{
    public function index()
    {
        $reparations = Reparation::with(['vehicule', 'technicien'])->get();
        return view('reparations.index', compact('reparations'));
    }

    public function create()
    {
        $vehicules = Vehicule::all();
        $techniciens = Technicien::all();
        return view('reparations.create', compact('vehicules', 'techniciens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'objet_reparation' => 'required|string',
            'duree_main_oeuvre' => 'nullable|integer',
        ]);

        Reparation::create($validated);

        return redirect()->route('reparations.index')->with('success', 'Réparation enregistrée avec succès.');
    }

    public function edit($id)
    {
        $reparation = Reparation::findOrFail($id);
        $vehicules = Vehicule::all();
        $techniciens = Technicien::all();
        return view('reparations.edit', compact('reparation', 'vehicules', 'techniciens'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'technicien_id' => 'nullable|exists:techniciens,id',
            'date' => 'required|date',
            'objet_reparation' => 'required|string',
            'duree_main_oeuvre' => 'nullable|integer',
        ]);

        $reparation = Reparation::findOrFail($id);
        $reparation->update($validated);

        return redirect()->route('reparations.index')->with('success', 'Réparation modifiée avec succès.');
    }

    public function show(Reparation $reparation)
    {
        $reparation->load(['vehicule', 'technicien']);
        return view('reparations.show', compact('reparation'));
    }

    public function destroy(Reparation $reparation)
    {
        $reparation->delete();
        return redirect()->route('reparations.index')->with('success', 'Réparation supprimée avec succès.');
    }
}
