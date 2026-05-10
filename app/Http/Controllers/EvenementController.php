<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EvenementController extends Controller
{
    public function index()
    {
        $evenements = \App\Models\Evenement::all();
        return view('evenements.index', compact('evenements'));
    }

    public function create()
    {
        // Retourne la vue pour le formulaire [cite: 10]
        return view('evenements.create');
    }

    public function edit(\App\Models\Evenement $evenement)
    {
        return view('evenements.edit', compact('evenement'));
    }

    public function store(Request $request)
    {
        // Validation des données provenant du formulaire create/edit
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'nullable|numeric|min:0',
            'lieu' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        // Mapper les clés du formulaire vers les colonnes de la BDD
        $data = [
            'titre' => $validated['titre'],
            'description' => $validated['description'] ?? null,
            'lieu' => $validated['lieu'],
            // garantir un entier pour la colonne non-nullable
            'prix_entree' => isset($validated['prix']) ? (int) $validated['prix'] : 0,
            // convertir en datetime attendu par la colonne
            'date_debut' => isset($validated['date']) ? \Carbon\Carbon::parse($validated['date'])->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'),
            // valeurs par défaut pour colonnes exigées par la migration
            'organisateur' => auth()->check() ? auth()->user()->name : 'Anonyme',
            'devise' => 'CDF',
        ];

        try {
            \App\Models\Evenement::create($data);
        } catch (\Throwable $e) {
            Log::error('Erreur création événement: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', "Impossible d'enregistrer l'événement pour le moment.");
        }

        return redirect('/evenements')->with('success', "Événement enregistré avec succès.");
    }

    public function update(Request $request, \App\Models\Evenement $evenement)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'prix' => 'nullable|numeric|min:0',
            'lieu' => 'required|string|max:255',
            'date' => 'required|date',
        ]);

        $data = [
            'titre' => $validated['titre'],
            'description' => $validated['description'] ?? null,
            'lieu' => $validated['lieu'],
            'prix_entree' => isset($validated['prix']) ? (int) $validated['prix'] : 0,
            'date_debut' => isset($validated['date']) ? \Carbon\Carbon::parse($validated['date'])->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s'),
            'organisateur' => auth()->check() ? auth()->user()->name : 'Anonyme',
            'devise' => 'CDF',
        ];

        try {
            $evenement->update($data);
        } catch (\Throwable $e) {
            Log::error('Erreur mise à jour événement: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', "Impossible de mettre à jour l'événement.");
        }

        return redirect('/evenements')->with('success', "Événement mis à jour.");
    }

    public function destroy(\App\Models\Evenement $evenement)
    {
        try {
            $evenement->delete();
        } catch (\Throwable $e) {
            Log::error('Erreur suppression événement: ' . $e->getMessage());
            return redirect('/evenements')->with('error', "Impossible de supprimer l'événement.");
        }

        return redirect('/evenements')->with('success', "Événement supprimé.");
    }
}
