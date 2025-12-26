<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\Filiere;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class ProfesseurController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Professeur::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('nom', 'like', "%{$search}%")->orWhere('prenom', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $professeurs = $query->withCount(['affectations', 'cahiersDeTexte'])->orderBy('nom')->paginate($request->per_page ?? 15);

        return response()->json(['success' => true, 'data' => $professeurs]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|unique:professeurs,email',
            'password' => 'required|string|min:8',
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
        ]);

        $professeur = Professeur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telephone' => $request->telephone,
            'specialite' => $request->specialite,
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'message' => 'Professeur créé', 'data' => $professeur], 201);
    }

    public function show(Professeur $professeur): JsonResponse
    {
        $professeur->load(['affectations.matiere', 'affectations.groupe.filiere']);
        $professeur->loadCount(['affectations', 'cahiersDeTexte']);
        return response()->json(['success' => true, 'data' => $professeur]);
    }

    public function update(Request $request, Professeur $professeur): JsonResponse
    {
        $request->validate([
            'nom' => 'sometimes|string|max:100',
            'prenom' => 'sometimes|string|max:100',
            'email' => "sometimes|email|unique:professeurs,email,{$professeur->id}",
            'password' => 'sometimes|string|min:8',
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['nom', 'prenom', 'email', 'telephone', 'specialite']);
        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $professeur->update($data);

        return response()->json(['success' => true, 'message' => 'Professeur mis à jour', 'data' => $professeur]);
    }

    public function destroy(Professeur $professeur): JsonResponse
    {
        if ($professeur->affectations()->exists()) {
            return response()->json(['success' => false, 'message' => 'Ce professeur a des affectations'], 400);
        }

        $professeur->delete();
        return response()->json(['success' => true, 'message' => 'Professeur supprimé']);
    }

    public function toggleStatus(Professeur $professeur): JsonResponse
    {
        $professeur->update(['is_active' => !$professeur->is_active]);
        return response()->json(['success' => true, 'message' => 'Statut modifié', 'data' => $professeur]);
    }

    // Routes Professeur
    public function profile(Request $request): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $request->user()]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $professeur = $request->user();

        $request->validate([
            'nom' => 'sometimes|string|max:100',
            'prenom' => 'sometimes|string|max:100',
            'telephone' => 'nullable|string|max:20',
            'password' => 'sometimes|string|min:8|confirmed',
        ]);

        $data = $request->only(['nom', 'prenom', 'telephone']);
        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $professeur->update($data);

        return response()->json(['success' => true, 'message' => 'Profil mis à jour', 'data' => $professeur->fresh()]);
    }

    public function mesFilieres(Request $request): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $request->user()->getFilieres()]);
    }

    public function mesMatieres(Request $request): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $request->user()->getMatieres()]);
    }

    public function mesGroupes(Request $request): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $request->user()->getGroupes()]);
    }

    public function mesAffectations(Request $request): JsonResponse
    {
        $affectations = $request->user()->affectations()
            ->with(['matiere.module', 'groupe.filiere'])
            ->where('is_active', true)
            ->withCount('cahiersDeTexte')
            ->get();

        return response()->json(['success' => true, 'data' => $affectations]);
    }

    public function matieresByFiliere(Request $request, Filiere $filiere): JsonResponse
    {
        $professeur = $request->user();
        $matiereIds = $professeur->affectations()
            ->whereHas('groupe', fn($q) => $q->where('filiere_id', $filiere->id))
            ->where('is_active', true)
            ->pluck('matiere_id');

        $matieres = Matiere::whereIn('id', $matiereIds)->with('module')->get();

        return response()->json(['success' => true, 'data' => $matieres]);
    }

    public function groupesByMatiere(Request $request, Matiere $matiere): JsonResponse
    {
        $professeur = $request->user();
        $affectations = $professeur->affectations()
            ->where('matiere_id', $matiere->id)
            ->where('is_active', true)
            ->with(['groupe.filiere'])
            ->withCount('cahiersDeTexte')
            ->get();

        return response()->json(['success' => true, 'data' => $affectations]);
    }

    public function stats(Request $request): JsonResponse
    {
        $professeur = $request->user();

        $stats = [
            'total_seances' => $professeur->cahiersDeTexte()->count(),
            'seances_ce_mois' => $professeur->cahiersDeTexte()
                ->whereMonth('date_seance', now()->month)
                ->whereYear('date_seance', now()->year)
                ->count(),
            'affectations_actives' => $professeur->affectations()->where('is_active', true)->count(),
            'heures_totales' => $professeur->cahiersDeTexte->sum('duree'),
        ];

        return response()->json(['success' => true, 'data' => $stats]);
    }
}
