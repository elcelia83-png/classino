<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Professeur;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\Matiere;
use App\Models\Affectation;
use App\Models\CahierDeTexte;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function admin(): JsonResponse
    {
        $stats = [
            'professeurs' => ['total' => Professeur::count(), 'actifs' => Professeur::where('is_active', true)->count()],
            'filieres' => ['total' => Filiere::count(), 'actives' => Filiere::where('is_active', true)->count()],
            'groupes' => ['total' => Groupe::count(), 'actifs' => Groupe::where('is_active', true)->count()],
            'modules' => Module::count(),
            'matieres' => Matiere::count(),
            'affectations' => ['total' => Affectation::count(), 'actives' => Affectation::where('is_active', true)->count()],
            'cahiers' => [
                'total' => CahierDeTexte::count(),
                'ce_mois' => CahierDeTexte::whereMonth('date_seance', now()->month)->whereYear('date_seance', now()->year)->count(),
            ],
        ];

        $dernieresSeances = CahierDeTexte::with(['affectation.professeur', 'affectation.matiere', 'affectation.groupe'])
            ->orderBy('created_at', 'desc')->limit(5)->get();

        return response()->json(['success' => true, 'data' => ['stats' => $stats, 'dernieres_seances' => $dernieresSeances]]);
    }

    public function adminStats(): JsonResponse
    {
        $seancesParType = CahierDeTexte::selectRaw('type_seance, COUNT(*) as total')
            ->groupBy('type_seance')->get()->pluck('total', 'type_seance');

        $topProfesseurs = Professeur::withCount('cahiersDeTexte')
            ->orderBy('cahiers_de_texte_count', 'desc')->limit(5)->get()
            ->map(fn($p) => ['id' => $p->id, 'nom_complet' => $p->nom_complet, 'total_seances' => $p->cahiers_de_texte_count]);

        return response()->json(['success' => true, 'data' => ['seances_par_type' => $seancesParType, 'top_professeurs' => $topProfesseurs]]);
    }

    public function professeur(Request $request): JsonResponse
    {
        $professeur = $request->user();

        $stats = [
            'affectations' => $professeur->affectations()->where('is_active', true)->count(),
            'matieres' => $professeur->getMatieres()->count(),
            'groupes' => $professeur->getGroupes()->count(),
            'seances' => [
                'total' => $professeur->cahiersDeTexte()->count(),
                'ce_mois' => $professeur->cahiersDeTexte()->whereMonth('date_seance', now()->month)->whereYear('date_seance', now()->year)->count(),
            ],
        ];

        $dernieresSeances = $professeur->cahiersDeTexte()
            ->with(['affectation.matiere', 'affectation.groupe'])
            ->orderBy('date_seance', 'desc')->limit(5)->get();

        $affectations = $professeur->affectations()
            ->with(['matiere', 'groupe.filiere'])
            ->where('is_active', true)
            ->withCount('cahiersDeTexte')->get()
            ->map(fn($a) => [
                'id' => $a->id,
                'matiere' => $a->matiere->nom,
                'groupe' => $a->groupe->nom_complet,
                'seances' => $a->cahiers_de_texte_count,
                'taux_remplissage' => $a->taux_remplissage,
            ]);

        return response()->json(['success' => true, 'data' => [
            'stats' => $stats,
            'dernieres_seances' => $dernieresSeances,
            'affectations' => $affectations,
        ]]);
    }
}
