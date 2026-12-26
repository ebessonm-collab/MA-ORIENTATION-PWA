<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;
use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\Career;

class GamificationAndLocalDataSeeder extends Seeder
{
    public function run(): void
    {
        // Badges
        $badges = [
            ['name' => 'Premier Pas', 'slug' => 'premier-pas', 'description' => 'Tu as saisi ton premier bulletin', 'points_required' => 10],
            ['name' => 'Explorateur', 'slug' => 'explorateur', 'description' => 'Tu as consulté 5 ressources', 'points_required' => 25],
            ['name' => 'CAP Complet', 'slug' => 'cap-complet', 'description' => 'Ton CAP PARCOURS est bien rempli', 'points_required' => 50],
            ['name' => 'Quiz Master', 'slug' => 'quiz-master', 'description' => 'Tu as réussi 3 quiz', 'points_required' => 30],
            ['name' => 'Orienté', 'slug' => 'oriente', 'description' => 'Tu as reçu des recommandations personnalisées', 'points_required' => 40],
        ];
        foreach ($badges as $b) {
            Badge::firstOrCreate(['slug' => $b['slug']], $b);
        }

        // Établissements ivoiriens
        $establishments = [
            [
                'name' => 'Université Félix Houphouët-Boigny',
                'city' => 'Abidjan',
                'type' => 'Université',
                'region' => 'Lagunes',
                'programs' => [
                    ['name' => 'Licence Informatique', 'level' => 'Bac+3', 'min_average' => 12, 'series_required' => 'C,D'],
                    ['name' => 'Médecine', 'level' => 'Bac+7', 'min_average' => 14, 'series_required' => 'C,D'],
                ]
            ],
            [
                'name' => 'INP-HB (Yamoussoukro)',
                'city' => 'Yamoussoukro',
                'type' => 'Grande École',
                'region' => 'Lacs',
                'programs' => [
                    ['name' => 'Ingénieur Informatique', 'level' => 'Bac+5', 'min_average' => 13, 'series_required' => 'C'],
                    ['name' => 'Génie Civil', 'level' => 'Bac+5', 'min_average' => 12, 'series_required' => 'C,D'],
                ]
            ],
            [
                'name' => 'Lycée Technique d\'Abidjan',
                'city' => 'Abidjan',
                'type' => 'Lycée Technique',
                'region' => 'Lagunes',
                'programs' => [
                    ['name' => 'BTS Informatique', 'level' => 'Bac+2', 'min_average' => 10, 'series_required' => 'C,D'],
                    ['name' => 'BTS Comptabilité', 'level' => 'Bac+2', 'min_average' => 10, 'series_required' => 'A1,A2,C,D'],
                ]
            ],
            [
                'name' => 'Université Alassane Ouattara',
                'city' => 'Bouaké',
                'type' => 'Université',
                'region' => 'Gbêkê',
                'programs' => [
                    ['name' => 'Licence Droit', 'level' => 'Bac+3', 'min_average' => 11, 'series_required' => 'A1,A2'],
                    ['name' => 'Licence Économie', 'level' => 'Bac+3', 'min_average' => 11, 'series_required' => 'A1,A2,C,D'],
                ]
            ],
        ];

        foreach ($establishments as $data) {
            $est = Establishment::firstOrCreate(
                ['name' => $data['name']],
                ['city' => $data['city'], 'type' => $data['type'], 'region' => $data['region']]
            );
            foreach ($data['programs'] as $prog) {
                EstablishmentProgram::firstOrCreate(
                    ['establishment_id' => $est->id, 'name' => $prog['name']],
                    $prog
                );
            }
        }

        // Quiz exemple (style TurboLearn)
        $quiz = Quiz::firstOrCreate(
            ['title' => 'Révision Maths - Fonctions'],
            [
                'description' => 'Quiz rapide sur les fonctions (Terminale C/D)',
                'subject' => 'Mathématiques',
                'level' => 'Terminale',
                'duration_minutes' => 8
            ]
        );

        $questions = [
            [
                'question' => 'Quelle est la dérivée de f(x) = x² ?',
                'options' => ['2x', 'x', 'x²', '2'],
                'correct_answer' => '2x',
                'explanation' => 'La dérivée de xⁿ est n·xⁿ⁻¹. Pour n=2 → 2x.'
            ],
            [
                'question' => 'Une fonction est dite croissante sur un intervalle si...',
                'options' => ['Sa dérivée est positive', 'Sa dérivée est négative', 'Elle est toujours positive', 'Elle passe par l\'origine'],
                'correct_answer' => 'Sa dérivée est positive',
                'explanation' => 'f\'(x) ≥ 0 sur l\'intervalle signifie que f est croissante.'
            ],
        ];

        foreach ($questions as $q) {
            QuizQuestion::firstOrCreate(
                ['quiz_id' => $quiz->id, 'question' => $q['question']],
                $q
            );
        }

        // Enrichir quelques métiers "d'ici"
        Career::where('name', 'Ingénieur Informatique')->update([
            'description' => 'Très demandé en Côte d\'Ivoire (fintech, startups, administration). Salaire débutant : 300 000 - 600 000 FCFA.'
        ]);
    }
}
