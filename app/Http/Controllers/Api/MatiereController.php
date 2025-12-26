<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MatiereController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Matiere::with('module.filiere');

        if ($request->has('module_id')) $query->where('module_id', $request->module_id);
        if ($request->has('is_active')) $query->where('is_active', $request->boolean('is_active'));

        return response()->json(['success' => true, 'data' => $query->orderBy('code')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'code' => 'required|string|max:20|unique:matieres,code',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'volume_horaire_cours' => 'required|integer|min:0',
            'volume_horaire_tp' => 'required|integer|min:0',
            'coefficient' => 'required|integer|min:1',
        ]);

        $matiere = Matiere::create($request->only(['module_id', 'code', 'nom', 'description', 'volume_horaire_cours', 'volume_horaire_tp', 'coefficient']) + ['is_active' => true]);
        return response()->json(['success' => true, 'message' => 'Matière créée', 'data' => $matiere->load('module')], 201);
    }

    public function show(Matiere $matiere): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $matiere->load('module.filiere')]);
    }

    public function update(Request $request, Matiere $matiere): JsonResponse
    {
        $request->validate([
            'module_id' => 'sometimes|exists:modules,id',
            'code' => "sometimes|string|max:20|unique:matieres,code,{$matiere->id}",
            'nom' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'volume_horaire_cours' => 'sometimes|integer|min:0',
            'volume_horaire_tp' => 'sometimes|integer|min:0',
            'coefficient' => 'sometimes|integer|min:1',
        ]);

        $matiere->update($request->only(['module_id', 'code', 'nom', 'description', 'volume_horaire_cours', 'volume_horaire_tp', 'coefficient']));
        return response()->json(['success' => true, 'message' => 'Matière mise à jour', 'data' => $matiere]);
    }

    public function destroy(Matiere $matiere): JsonResponse
    {
        if ($matiere->affectations()->exists()) {
            return response()->json(['success' => false, 'message' => 'Cette matière a des affectations'], 400);
        }

        $matiere->delete();
        return response()->json(['success' => true, 'message' => 'Matière supprimée']);
    }

    public function toggleStatus(Matiere $matiere): JsonResponse
    {
        $matiere->update(['is_active' => !$matiere->is_active]);
        return response()->json(['success' => true, 'message' => 'Statut modifié', 'data' => $matiere]);
    }
}
