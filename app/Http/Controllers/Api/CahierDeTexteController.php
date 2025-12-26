<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CahierDeTexte;
use App\Models\Affectation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CahierDeTexteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $professeur = $request->user();

        $query = CahierDeTexte::whereHas('affectation', fn($q) => $q->where('professeur_id', $professeur->id))
            ->with(['affectation.matiere', 'affectation.groupe.filiere']);

        if ($request->has('affectation_id')) $query->where('affectation_id', $request->affectation_id);
        if ($request->has('date_debut') && $request->has('date_fin')) {
            $query->whereBetween('date_seance', [$request->date_debut, $request->date_fin]);
        }
        if ($request->has('type_seance')) $query->where('type_seance', $request->type_seance);

        return response()->json(['success' => true, 'data' => $query->orderBy('date_seance', 'desc')->paginate($request->per_page ?? 15)]);
    }

    public function store(Request $request): JsonResponse
    {
        $professeur = $request->user();

        $request->validate([
            'affectation_id' => 'required|exists:affectations,id',
            'date_seance' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'type_seance' => 'required|in:cours,tp,td,examen,revision',
            'titre_chapitre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'objectifs' => 'nullable|string',
            'remarques' => 'nullable|string',
            'jour_ferie' => 'boolean',
        ]);

        // Vérifier que l'affectation appartient au professeur
        $affectation = Affectation::where('id', $request->affectation_id)
            ->where('professeur_id', $professeur->id)->firstOrFail();

        $cahier = CahierDeTexte::create([
            'affectation_id' => $affectation->id,
            'date_seance' => $request->date_seance,
            'heure_debut' => $request->heure_debut,
            'heure_fin' => $request->heure_fin,
            'type_seance' => $request->type_seance,
            'titre_chapitre' => $request->titre_chapitre,
            'contenu' => $request->contenu,
            'objectifs' => $request->objectifs,
            'remarques' => $request->remarques,
            'jour_ferie' => $request->boolean('jour_ferie'),
            'is_visible' => !$request->boolean('jour_ferie'),
        ]);

        return response()->json(['success' => true, 'message' => 'Séance ajoutée', 'data' => $cahier->load(['affectation.matiere', 'affectation.groupe'])], 201);
    }

    public function show(Request $request, CahierDeTexte $cahier): JsonResponse
    {
        if ($cahier->affectation->professeur_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        return response()->json(['success' => true, 'data' => $cahier->load(['affectation.matiere.module', 'affectation.groupe.filiere'])]);
    }

    public function update(Request $request, CahierDeTexte $cahier): JsonResponse
    {
        if ($cahier->affectation->professeur_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        $request->validate([
            'date_seance' => 'sometimes|date',
            'heure_debut' => 'sometimes|date_format:H:i',
            'heure_fin' => 'sometimes|date_format:H:i',
            'type_seance' => 'sometimes|in:cours,tp,td,examen,revision',
            'titre_chapitre' => 'sometimes|string|max:255',
            'contenu' => 'sometimes|string',
            'objectifs' => 'nullable|string',
            'remarques' => 'nullable|string',
            'jour_ferie' => 'boolean',
        ]);

        $data = $request->only(['date_seance', 'heure_debut', 'heure_fin', 'type_seance', 'titre_chapitre', 'contenu', 'objectifs', 'remarques', 'jour_ferie']);
        if ($request->has('jour_ferie')) {
            $data['is_visible'] = !$request->boolean('jour_ferie');
        }

        $cahier->update($data);

        return response()->json(['success' => true, 'message' => 'Séance mise à jour', 'data' => $cahier->fresh(['affectation.matiere', 'affectation.groupe'])]);
    }

    public function destroy(Request $request, CahierDeTexte $cahier): JsonResponse
    {
        if ($cahier->affectation->professeur_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        $cahier->delete();
        return response()->json(['success' => true, 'message' => 'Séance supprimée']);
    }

    public function byAffectation(Request $request, Affectation $affectation): JsonResponse
    {
        if ($affectation->professeur_id !== $request->user()->id) {
            return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
        }

        $cahiers = $affectation->cahiersDeTexte()->orderBy('date_seance', 'desc')->get();

        return response()->json(['success' => true, 'data' => [
            'affectation' => $affectation->load(['matiere.module', 'groupe.filiere']),
            'cahiers' => $cahiers,
            'stats' => [
                'total_seances' => $cahiers->count(),
                'taux_remplissage' => $affectation->taux_remplissage,
            ],
        ]]);
    }

    // Admin routes
    public function indexAdmin(Request $request): JsonResponse
    {
        $query = CahierDeTexte::with(['affectation.professeur', 'affectation.matiere', 'affectation.groupe.filiere']);

        if ($request->has('professeur_id')) $query->whereHas('affectation', fn($q) => $q->where('professeur_id', $request->professeur_id));
        if ($request->has('filiere_id')) $query->whereHas('affectation.groupe', fn($q) => $q->where('filiere_id', $request->filiere_id));

        return response()->json(['success' => true, 'data' => $query->orderBy('date_seance', 'desc')->paginate($request->per_page ?? 20)]);
    }

    public function showAdmin(CahierDeTexte $cahier): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $cahier->load(['affectation.professeur', 'affectation.matiere.module', 'affectation.groupe.filiere'])]);
    }

    public function suiviRemplissage(): JsonResponse
    {
        $affectations = Affectation::with(['professeur', 'matiere', 'groupe.filiere'])
            ->where('is_active', true)
            ->withCount('cahiersDeTexte')
            ->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'professeur' => $a->professeur->nom_complet,
                'matiere' => $a->matiere->nom,
                'groupe' => $a->groupe->nom_complet,
                'total_seances' => $a->cahiers_de_texte_count,
                'taux_remplissage' => $a->taux_remplissage,
            ]);

        return response()->json(['success' => true, 'data' => $affectations]);
    }
}
