<?php

namespace App\Http\Controllers;

use App\Models\Technicien;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class TechnicienController extends Controller
{
    // Afficher tous les techniciens
    public function index(){
        $techniciens = Technicien::all();
        return view('techniciens.index',compact('techniciens'));
    }

    // Ajouter un technicien
    public function create(){
        return view('techniciens.create');
    }

    // Modifier un technicien
    public function edit($id){
        $technicien = Technicien::findOrFail( $id );
        return view('techniciens.edit', compact('technicien'));
    }

    public function update(Request $request, $id)
{
    $technicien = Technicien::findOrFail($id);
    $technicien->update($request->all());
    return redirect()->route('techniciens.index')->with('success', 'Technicien modifié avec succès.');
}

    public function store(Request $request){
        $validated = $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'specialite' => 'nullable',
        ]);

        Technicien::create($validated);

        return redirect()->route('techniciens.index')->with('success', 'Technicien enregistré avec succès.');
    }

    // Supprimer un technicien
    public function destroy(Technicien $Technicien){
    $Technicien->delete();
    return redirect()->route('techniciens.index')->with('success', 'Technicien supprimé avec succès.');
}

}