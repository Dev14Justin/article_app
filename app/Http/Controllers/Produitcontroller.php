<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;

class Produitcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produits = Produit::all();
        return view('listeproduit', compact('produits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('ajout');//retourner la vue de l'ajout de nouveau produit
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //regle de validation
        $data_validate = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);
        
        if ($request->hasFile('image')){
            $path=$request->file('image')->store('image_store', 'public');
            $data_validate['image']=$path;
            
        }

        Produit::create($data_validate);
        return redirect()->back()->with('success', 'Produit a été ajouté avec succès');

        // dd($data_validate); //For debugging, remove this in production


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produit = Produit::findOrFail($id);
        return view('detail', compact('produit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produit = Produit::findOrFail($id);
        return view('modifier', compact('produit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produit = Produit::findOrFail($id);

        $data_validate = $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);
        
        if ($request->hasFile('image')){
            $path=$request->file('image')->store('image_store', 'public');
            $data_validate['image']=$path;
        }

        $produit->update($data_validate);

        return redirect()->route('produit.index')->with('success', 'Modifier a été ajouté avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produit =Produit::findOrFail($id);
        $produit->delete();
        return redirect()->route('produit.index')->with('success', 'Modifier a été ajouté avec succès');
    }
}
