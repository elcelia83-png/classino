<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Filiere;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FiliereController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Filiere::withCount(['groupes', 'modules']);

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $filieres = $query->orderBy('code')->get();
        return response()->json(['success' => true, 'data' => $filieres]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:20|unique:filieres,code',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $filiere = Filiere::create($request->only(['code', 'nom', 'description']) + ['is_active' => true]);
        return response()->json(['success' => true, 'message' => 'Filière créée', 'data' => $filiere], 201);
    }

    public function show(Filiere $filiere): JsonResponse
    {
        $filiere->load(['groupes', 'modules.matieres']);
        $filiere->loadCount(['groupes', 'modules']);
        return response()->json(['success' => true, 'data' => $filiere]);
    }

    public function update(Request $request, Filiere $filiere): JsonResponse
    {
        $request->validate([
            'code' => "sometimes|string|max:20|unique:filieres,code,{$filiere->id}",
            'nom' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $filiere->update($request->only(['code', 'nom', 'description']));
        return response()->json(['success' => true, 'message' => 'Filière mise à jour', 'data' => $filiere]);
    }

    public function destroy(Filiere $filiere): JsonResponse
    {
        if ($filiere->groupes()->exists() || $filiere->modules()->exists()) {
            return response()->json(['success' => false, 'message' => 'Cette filière contient des groupes ou modules'], 400);
        }

        $filiere->delete();
        return response()->json(['success' => true, 'message' => 'Filière supprimée']);
    }

    public function toggleStatus(Filiere $filiere): JsonResponse
    {
        $filiere->update(['is_active' => !$filiere->is_active]);
        return response()->json(['success' => true, 'message' => 'Statut modifié', 'data' => $filiere]);
    }

    public function getModules(Filiere $filiere): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $filiere->modules()->with('matieres')->get()]);
    }

    public function getGroupes(Filiere $filiere): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $filiere->groupes()->where('is_active', true)->get()]);
    }
}
