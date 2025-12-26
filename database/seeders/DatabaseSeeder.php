<?php

namespace Database\Seeders;

use App\Models\Administrateur;
use App\Models\Professeur;
use App\Models\Filiere;
use App\Models\Groupe;
use App\Models\Module;
use App\Models\Matiere;
use App\Models\Affectation;
use App\Models\CahierDeTexte;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        Administrateur::create([
            'nom' => 'Admin',
            'prenom' => 'Super',
            'email' => 'admin@cahierdetexte.ma',
            'password' => Hash::make('password123'),
        ]);

        // Professeurs
        $professeurs = [];
        $profsData = [
            ['Benani', 'Youssef', 'youssef.benani@cahierdetexte.ma', 'Développement Web'],
            ['El Fassi', 'Fatima', 'fatima.elfassi@cahierdetexte.ma', 'Base de données'],
            ['Tazi', 'Mohammed', 'mohammed.tazi@cahierdetexte.ma', 'Réseaux'],
            ['Chraibi', 'Amina', 'amina.chraibi@cahierdetexte.ma', 'Intelligence Artificielle'],
        ];

        foreach ($profsData as $p) {
            $professeurs[] = Professeur::create([
                'nom' => $p[0], 'prenom' => $p[1], 'email' => $p[2],
                'password' => Hash::make('password123'), 'specialite' => $p[3], 'is_active' => true,
            ]);
        }

        // Filières
        $filieres = [];
        $filieresData = [
            ['MIAGE', 'Méthodes Informatiques Appliquées à la Gestion'],
            ['GL', 'Génie Logiciel'],
            ['RI', 'Réseaux Informatiques'],
            ['IA', 'Intelligence Artificielle'],
        ];

        foreach ($filieresData as $f) {
            $filieres[$f[0]] = Filiere::create(['code' => $f[0], 'nom' => $f[1], 'is_active' => true]);
        }

        // Groupes
        $groupes = [];
        foreach ($filieres as $code => $filiere) {
            foreach (['Groupe A', 'Groupe B'] as $nom) {
                $groupes[] = Groupe::create([
                    'filiere_id' => $filiere->id,
                    'nom' => $nom,
                    'annee_scolaire' => '2025-2026',
                    'effectif' => rand(25, 35),
                    'is_active' => true,
                ]);
            }
        }

        // Modules & Matières
        $modulesData = [
            'MIAGE' => [
                ['M1-DEV', 'Développement Web', 'S1', [
                    ['REACT', 'React.js', 20, 40],
                    ['LARAVEL', 'Laravel', 25, 45],
                ]],
                ['M2-BDD', 'Bases de Données', 'S1', [
                    ['SQL', 'SQL & MySQL', 25, 25],
                    ['NOSQL', 'NoSQL', 15, 20],
                ]],
            ],
            'GL' => [
                ['GL1-POO', 'Programmation OO', 'S1', [
                    ['JAVA', 'Java Avancé', 25, 40],
                    ['DESIGN', 'Design Patterns', 20, 20],
                ]],
            ],
            'RI' => [
                ['RI1-RES', 'Réseaux', 'S1', [
                    ['TCP-IP', 'TCP/IP', 25, 30],
                    ['CISCO', 'Cisco', 20, 40],
                ]],
            ],
            'IA' => [
                ['IA1-ML', 'Machine Learning', 'S1', [
                    ['PYTHON-DS', 'Python Data Science', 20, 35],
                    ['ML-BASE', 'Fondamentaux ML', 30, 30],
                ]],
            ],
        ];

        $matieres = [];
        foreach ($modulesData as $filiereCode => $modules) {
            $filiere = $filieres[$filiereCode];
            foreach ($modules as $mod) {
                $module = Module::create([
                    'filiere_id' => $filiere->id,
                    'code' => $mod[0], 'nom' => $mod[1], 'semestre' => $mod[2], 'is_active' => true,
                ]);

                foreach ($mod[3] as $mat) {
                    $matieres[$mat[0]] = Matiere::create([
                        'module_id' => $module->id,
                        'code' => $mat[0], 'nom' => $mat[1],
                        'volume_horaire_cours' => $mat[2], 'volume_horaire_tp' => $mat[3],
                        'coefficient' => rand(1, 3), 'is_active' => true,
                    ]);
                }
            }
        }

        // Affectations & Cahiers
        $assignments = [
            0 => ['REACT', 'LARAVEL'],
            1 => ['SQL', 'NOSQL'],
            2 => ['TCP-IP', 'CISCO'],
            3 => ['PYTHON-DS', 'ML-BASE'],
        ];

        foreach ($assignments as $profIndex => $codes) {
            $prof = $professeurs[$profIndex];
            foreach ($codes as $code) {
                if (!isset($matieres[$code])) continue;
                $matiere = $matieres[$code];

                $filiereId = $matiere->module->filiere_id;
                $groupesFiliere = Groupe::where('filiere_id', $filiereId)->get();

                foreach ($groupesFiliere as $groupe) {
                    $affectation = Affectation::create([
                        'professeur_id' => $prof->id,
                        'matiere_id' => $matiere->id,
                        'groupe_id' => $groupe->id,
                        'annee_scolaire' => '2025-2026',
                        'is_active' => true,
                    ]);

                    // Créer des séances
                    $date = Carbon::now()->subWeeks(3);
                    foreach (['Introduction', 'Concepts fondamentaux', 'Mise en pratique'] as $i => $titre) {
                        $date->addDays(7);
                        CahierDeTexte::create([
                            'affectation_id' => $affectation->id,
                            'date_seance' => $date->format('Y-m-d'),
                            'heure_debut' => '08:30',
                            'heure_fin' => '10:30',
                            'type_seance' => $i % 2 === 0 ? 'cours' : 'tp',
                            'titre_chapitre' => $titre,
                            'contenu' => "Contenu de la séance : {$titre}",
                            'objectifs' => 'Objectifs pédagogiques',
                            'jour_ferie' => false,
                            'is_visible' => true,
                        ]);
                    }
                }
            }
        }

        $this->command->info('✅ Base initialisée !');
        $this->command->info('📧 Admin: admin@cahierdetexte.ma / password123');
        $this->command->info('📧 Prof: youssef.benani@cahierdetexte.ma / password123');
    }
}
