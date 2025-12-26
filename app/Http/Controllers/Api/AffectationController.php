<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Affectation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AffectationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Affectation::with(['professeur', 'matiere.module', 'groupe.filiere']);

        if ($request->has('professeur_id')) $query->where('professeur_id', $request->professeur_id);
        if ($request->has('matiere_id')) $query->where('matiere_id', $request->matiere_id);
        if ($request->has('groupe_id')) $query->where('groupe_id', $request->groupe_id);
        if ($request->has('annee_scolaire')) $query->where('annee_scolaire', $request->annee_scolaire);
        if ($request->has('is_active')) $query->where('is_active', $request->boolean('is_active'));

        return response()->json(['success' => true, 'data' => $query->withCount('cahiersDeTexte')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'professeur_id' => 'required|exists:professeurs,id',
            'matiere_id' => 'required|exists:matieres,id',
            'groupe_id' => 'required|exists:groupes,id',
            'annee_scolaire' => 'required|string|max:20',
        ]);

        // Vérifier unicité
        $exists = Affectation::where('professeur_id', $request->professeur_id)
            ->where('matiere_id', $request->matiere_id)
            ->where('groupe_id', $request->groupe_id)
            ->where('annee_scolaire', $request->annee_scolaire)
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Cette affectation existe déjà'], 400);
        }

        $affectation = Affectation::create($request->only(['professeur_id', 'matiere_id', 'groupe_id', 'annee_scolaire']) + ['is_active' => true]);
        return response()->json(['success' => true, 'message' => 'Affectation créée', 'data' => $affectation->load(['professeur', 'matiere', 'groupe'])], 201);
    }

    public function show(Affectation $affectation): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $affectation->load(['professeur', 'matiere.module', 'groupe.filiere', 'cahiersDeTexte'])]);
    }

    public function update(Request $request, Affectation $affectation): JsonResponse
    {
        $request->validate([
            'professeur_id' => 'sometimes|exists:professeurs,id',
            'matiere_id' => 'sometimes|exists:matieres,id',
            'groupe_id' => 'sometimes|exists:groupes,id',
            'annee_scolaire' => 'sometimes|string|max:20',
        ]);

        $affectation->update($request->only(['professeur_id', 'matiere_id', 'groupe_id', 'annee_scolaire']));
        return response()->json(['success' => true, 'message' => 'Affectation mise à jour', 'data' => $affectation->load(['professeur', 'matiere', 'groupe'])]);
    }

    public function destroy(Affectation $affectation): JsonResponse
    {
        if ($affectation->cahiersDeTexte()->exists()) {
            return response()->json(['success' => false, 'message' => 'Cette affectation a des séances enregistrées'], 400);
        }

        $affectation->delete();
        return response()->json(['success' => true, 'message' => 'Affectation supprimée']);
    }

    public function toggleStatus(Affectation $affectation): JsonResponse
    {
        $affectation->update(['is_active' => !$affectation->is_active]);
        return response()->json(['success' => true, 'message' => 'Statut modifié', 'data' => $affectation]);
    }
}
