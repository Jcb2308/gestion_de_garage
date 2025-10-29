<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VehiculeController extends Controller
{
    // Afficher tous les véhicules
    public function index(){
        $vehicules = Vehicule::all();
        return view('vehicules.index',compact('vehicules'));
    }

    // Ajouter un véhicule

    public function create(){
        return view('vehicules.create');
    }
    

    // Modifier un véhicule
    public function edit($id){
        $vehicule = Vehicule::findOrFail( $id );
        return view('vehicules.edit', compact('vehicule'));
    }

    public function update(Request $request, $id)
{
    $vehicule = Vehicule::findOrFail($id);
    $vehicule->update($request->all());
    return redirect()->route('vehicules.index')->with('success', 'Véhicule modifié avec succès.');
}

public function store(Request $request){
        $validated = $request->validate([
            'immatriculation' => 'required|unique:vehicules',
            'marque' => 'required',
            'modele' => 'required',
            'couleur' => 'nullable',
            'annee' => 'nullable',
            'kilometrage' => 'nullable',
            'carrosserie' => 'nullable',
            'energie' => 'nullable',
            'boite' => 'nullable',
        ]);

        Vehicule::create($validated);

        return redirect()->route('vehicules.index')->with('success', 'Véhicule enregistré avec succès.');
    }

    // Supprimer un véhicule
    public function destroy(Vehicule $vehicule){
    $vehicule->delete();
    return redirect()->route('vehicules.index')->with('success', 'Véhicule supprimé avec succès.');
}




}