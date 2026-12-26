<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;
use App\Models\Quiz;
use App\Models\QuizQuestion;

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

    }
}
