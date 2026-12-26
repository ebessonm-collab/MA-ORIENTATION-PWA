<?php

namespace Database\Seeders;

use App\Models\AcademicResult;
use App\Models\CounselorNote;
use App\Models\Experience;
use App\Models\OrientationSession;
use App\Models\Skill;
use App\Models\Subject;
use App\Models\User;
use App\Notifications\ParentAlert;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSpacesSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@ma-orientation.ci')->first();
        $conseiller = User::where('email', 'conseiller@ma-orientation.ci')->first();
        $eleve = User::where('email', 'eleve@ma-orientation.ci')->first();
        $parent = User::where('email', 'parent@ma-orientation.ci')->first();

        if (! $admin || ! $conseiller || ! $eleve || ! $parent) {
            return;
        }

        $eleve->update(['school_name' => 'Lycée Moderne d\'Abidjan']);

        $second = User::updateOrCreate(
            ['email' => 'awa.kone@ma-orientation.ci'],
            [
                'name' => 'Awa Koné',
                'matricule' => '2024-ABJ-67890',
                'school_name' => 'Lycée Sainte Marie d\'Abidjan',
                'password' => 'password',
            ]
        );
        $second->syncRoles(['eleve']);

        DB::table('parent_student_links')->updateOrInsert(
            ['parent_id' => $parent->id, 'student_id' => $second->id],
            [
                'status' => 'validee',
                'requested_at' => now(),
                'validated_at' => now(),
                'validated_by' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('counselor_assignments')->updateOrInsert(
            ['counselor_id' => $conseiller->id, 'student_id' => $second->id],
            [
                'status' => 'active',
                'start_date' => now()->toDateString(),
                'assigned_by' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->seedBulletin($eleve, 1, 12.40, [
            'SVT' => 13, 'MATH' => 12, 'PC' => 11.5, 'FR' => 12.5, 'HG' => 13, 'PHILO' => 12, 'ANG' => 14, 'EPS' => 15, 'ART' => 13,
        ]);
        $this->seedBulletin($eleve, 2, 13.15, [
            'SVT' => 14, 'MATH' => 13, 'PC' => 12.5, 'FR' => 13, 'HG' => 13.5, 'PHILO' => 12.5, 'ANG' => 14.5, 'EPS' => 15, 'ART' => 14,
        ]);
        $this->seedBulletin($second, 2, 14.05, [
            'SVT' => 15, 'MATH' => 13.5, 'PC' => 14, 'FR' => 14, 'HG' => 13, 'PHILO' => 13.5, 'ANG' => 15, 'EPS' => 16, 'ART' => 14,
        ]);

        $skills = Skill::query()->pluck('id', 'name');

        $validated = Experience::updateOrCreate(
            ['user_id' => $eleve->id, 'title' => 'Projet tutoré en SVT'],
            [
                'description' => 'Réalisation d\'un exposé documenté sur la biodiversité lagunaire, avec recherches, supports visuels et présentation orale devant la classe.',
                'type' => 'projet',
                'status' => 'validated',
                'counselor_comment' => 'Bon projet, bien documenté.',
            ]
        );
        $validated->skills()->sync(array_filter([
            $skills['Communication'] ?? null,
            $skills['Organisation'] ?? null,
        ]));

        $pending = Experience::updateOrCreate(
            ['user_id' => $eleve->id, 'title' => 'Stage d\'observation en laboratoire'],
            [
                'description' => 'Observation d\'analyses biomédicales pendant trois jours, avec prise de notes sur les protocoles et les règles d\'hygiène.',
                'type' => 'stage',
                'status' => 'submitted',
                'counselor_comment' => null,
            ]
        );
        $pending->skills()->sync(array_filter([
            $skills['Autonomie'] ?? null,
            $skills['Résolution de problèmes'] ?? null,
        ]));

        Experience::updateOrCreate(
            ['user_id' => $second->id, 'title' => 'Club scientifique du lycée'],
            [
                'description' => 'Animation d\'ateliers de vulgarisation scientifique pour les classes de seconde.',
                'type' => 'extra',
                'status' => 'submitted',
            ]
        );

        OrientationSession::updateOrCreate(
            [
                'counselor_id' => $conseiller->id,
                'student_id' => $eleve->id,
                'subject' => 'Choix de filière post-BAC',
            ],
            [
                'scheduled_at' => now()->addDays(5)->setTime(10, 0),
                'notes' => 'Comparer médecine, pharmacie et licence informatique selon les résultats du 2e trimestre.',
                'status' => 'planned',
            ]
        );

        OrientationSession::updateOrCreate(
            [
                'counselor_id' => $conseiller->id,
                'student_id' => $eleve->id,
                'subject' => 'Suivi progression scolaire',
            ],
            [
                'scheduled_at' => now()->subDays(12)->setTime(15, 30),
                'notes' => 'Bilan du premier trimestre et organisation du travail personnel.',
                'status' => 'completed',
                'completed_at' => now()->subDays(12)->setTime(16, 15),
            ]
        );

        OrientationSession::updateOrCreate(
            [
                'counselor_id' => $conseiller->id,
                'student_id' => $second->id,
                'subject' => 'Projet professionnel',
            ],
            [
                'scheduled_at' => now()->addDays(9)->setTime(9, 0),
                'notes' => 'Explorer les métiers de la santé et de l\'enseignement.',
                'status' => 'planned',
            ]
        );

        CounselorNote::updateOrCreate(
            [
                'counselor_id' => $conseiller->id,
                'student_id' => $eleve->id,
                'body' => 'La progression en SVT et en mathématiques est encourageante. Continue à documenter tes expériences CAP PARCOURS avant le choix post-BAC.',
            ],
            ['visible_to_parent' => true]
        );

        CounselorNote::updateOrCreate(
            [
                'counselor_id' => $conseiller->id,
                'student_id' => $eleve->id,
                'body' => 'Prévoir un point interne sur la gestion du stress avant les évaluations du troisième trimestre.',
            ],
            ['visible_to_parent' => false]
        );

        if ($parent->notifications()->count() === 0) {
            $parent->notify(new ParentAlert(
                'Nouveau bulletin disponible',
                'Le bulletin du 2e trimestre de '.$eleve->name.' est consultable dans l\'espace parent.',
                'info'
            ));
            $parent->notify(new ParentAlert(
                'Expérience CAP PARCOURS validée',
                $eleve->name.' a une expérience validée : Projet tutoré en SVT.',
                'experience'
            ));
            $parent->notify(new ParentAlert(
                'Séance d\'orientation planifiée',
                'Une séance « Choix de filière post-BAC » a été planifiée pour '.$eleve->name.'.',
                'session'
            ));
            $parent->notify(new ParentAlert(
                'Nouveau conseil du conseiller',
                $conseiller->name.' a partagé un conseil concernant '.$eleve->name.'.',
                'counselor_note'
            ));
        }
    }

    private function seedBulletin(User $student, int $trimester, float $average, array $grades): void
    {
        $result = AcademicResult::updateOrCreate(
            [
                'user_id' => $student->id,
                'academic_year' => '2025-2026',
                'level' => 'terminale',
                'series_code' => 'D',
                'trimester' => $trimester,
            ],
            [
                'average' => $average,
                'total_coefficients' => 23,
                'status' => 'submitted',
            ]
        );

        $subjects = Subject::query()->pluck('id', 'short_code');
        $coefficients = [
            'SVT' => 4, 'MATH' => 4, 'PC' => 4, 'FR' => 3, 'HG' => 2, 'PHILO' => 2, 'ANG' => 1, 'EPS' => 1, 'ART' => 1,
        ];

        foreach ($grades as $code => $grade) {
            if (! isset($subjects[$code])) {
                continue;
            }

            $coef = $coefficients[$code] ?? 1;
            $result->items()->updateOrCreate(
                ['subject_id' => $subjects[$code]],
                [
                    'coefficient' => $coef,
                    'grade' => $grade,
                    'points' => $grade * $coef,
                ]
            );
        }
    }
}
