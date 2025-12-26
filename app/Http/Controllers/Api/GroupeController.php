<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Groupe;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GroupeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Groupe::with('filiere');

        if ($request->has('filiere_id')) $query->where('filiere_id', $request->filiere_id);
        if ($request->has('annee_scolaire')) $query->where('annee_scolaire', $request->annee_scolaire);
        if ($request->has('is_active')) $query->where('is_active', $request->boolean('is_active'));

        return response()->json(['success' => true, 'data' => $query->orderBy('nom')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'nom' => 'required|string|max:100',
            'annee_scolaire' => 'required|string|max:20',
            'effectif' => 'nullable|integer|min:0',
        ]);

        $groupe = Groupe::create($request->only(['filiere_id', 'nom', 'annee_scolaire', 'effectif']) + ['is_active' => true]);
        return response()->json(['success' => true, 'message' => 'Groupe créé', 'data' => $groupe->load('filiere')], 201);
    }

    public function show(Groupe $groupe): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $groupe->load('filiere')]);
    }

    public function update(Request $request, Groupe $groupe): JsonResponse
    {
        $request->validate([
            'filiere_id' => 'sometimes|exists:filieres,id',
            'nom' => 'sometimes|string|max:100',
            'annee_scolaire' => 'sometimes|string|max:20',
            'effectif' => 'nullable|integer|min:0',
        ]);

        $groupe->update($request->only(['filiere_id', 'nom', 'annee_scolaire', 'effectif']));
        return response()->json(['success' => true, 'message' => 'Groupe mis à jour', 'data' => $groupe->load('filiere')]);
    }

    public function destroy(Groupe $groupe): JsonResponse
    {
        if ($groupe->affectations()->exists()) {
            return response()->json(['success' => false, 'message' => 'Ce groupe a des affectations'], 400);
        }

        $groupe->delete();
        return response()->json(['success' => true, 'message' => 'Groupe supprimé']);
    }

    public function toggleStatus(Groupe $groupe): JsonResponse
    {
        $groupe->update(['is_active' => !$groupe->is_active]);
        return response()->json(['success' => true, 'message' => 'Statut modifié', 'data' => $groupe]);
    }
}
