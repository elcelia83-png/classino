<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ModuleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Module::with('filiere');

        if ($request->has('filiere_id')) $query->where('filiere_id', $request->filiere_id);
        if ($request->has('semestre')) $query->where('semestre', $request->semestre);
        if ($request->has('is_active')) $query->where('is_active', $request->boolean('is_active'));

        return response()->json(['success' => true, 'data' => $query->withCount('matieres')->orderBy('code')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'code' => 'required|string|max:20|unique:modules,code',
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'semestre' => 'required|in:S1,S2,S3,S4,S5,S6',
        ]);

        $module = Module::create($request->only(['filiere_id', 'code', 'nom', 'description', 'semestre']) + ['is_active' => true]);
        return response()->json(['success' => true, 'message' => 'Module créé', 'data' => $module->load('filiere')], 201);
    }

    public function show(Module $module): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $module->load(['filiere', 'matieres'])]);
    }

    public function update(Request $request, Module $module): JsonResponse
    {
        $request->validate([
            'filiere_id' => 'sometimes|exists:filieres,id',
            'code' => "sometimes|string|max:20|unique:modules,code,{$module->id}",
            'nom' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'semestre' => 'sometimes|in:S1,S2,S3,S4,S5,S6',
        ]);

        $module->update($request->only(['filiere_id', 'code', 'nom', 'description', 'semestre']));
        return response()->json(['success' => true, 'message' => 'Module mis à jour', 'data' => $module]);
    }

    public function destroy(Module $module): JsonResponse
    {
        if ($module->matieres()->exists()) {
            return response()->json(['success' => false, 'message' => 'Ce module contient des matières'], 400);
        }

        $module->delete();
        return response()->json(['success' => true, 'message' => 'Module supprimé']);
    }

    public function toggleStatus(Module $module): JsonResponse
    {
        $module->update(['is_active' => !$module->is_active]);
        return response()->json(['success' => true, 'message' => 'Statut modifié', 'data' => $module]);
    }

    public function getMatieres(Module $module): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $module->matieres()->where('is_active', true)->get()]);
    }
}
