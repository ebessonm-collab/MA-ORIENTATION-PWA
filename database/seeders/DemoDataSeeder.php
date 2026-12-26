<?php

namespace Database\Seeders;

use App\Models\Career;
use App\Models\Skill;
use App\Models\TrainingProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['eleve', 'parent', 'conseiller', 'admin'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@ma-orientation.ci'],
            ['name' => 'Administrateur', 'password' => 'password']
        );
        $admin->syncRoles(['admin']);

        $conseiller = User::firstOrCreate(
            ['email' => 'conseiller@ma-orientation.ci'],
            ['name' => 'Conseiller Test', 'password' => 'password']
        );
        $conseiller->syncRoles(['conseiller']);

        $eleve = User::firstOrCreate(
            ['email' => 'eleve@ma-orientation.ci'],
            [
                'name' => 'Élève Test',
                'matricule' => '2024-ABJ-12345',
                'password' => 'password',
            ]
        );
        if (! $eleve->matricule) {
            $eleve->update(['matricule' => '2024-ABJ-12345']);
        }
        $eleve->syncRoles(['eleve']);

        $parent = User::firstOrCreate(
            ['email' => 'parent@ma-orientation.ci'],
            ['name' => 'Parent Test', 'password' => 'password']
        );
        $parent->syncRoles(['parent']);

        DB::table('parent_student_links')->updateOrInsert(
            ['parent_id' => $parent->id, 'student_id' => $eleve->id],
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
            ['counselor_id' => $conseiller->id, 'student_id' => $eleve->id],
            [
                'status' => 'active',
                'start_date' => now()->toDateString(),
                'assigned_by' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $skills = ['Communication', 'Travail en équipe', 'Leadership', 'Résolution de problèmes', 'Créativité', 'Organisation', 'Autonomie'];
        foreach ($skills as $name) {
            Skill::firstOrCreate(['name' => $name]);
        }

        $careers = [
            ['name' => 'Ingénieur Informatique', 'domain' => 'Informatique', 'level_required' => 'Bac+5'],
            ['name' => 'Médecin', 'domain' => 'Santé', 'level_required' => 'Bac+7'],
            ['name' => 'Enseignant', 'domain' => 'Éducation', 'level_required' => 'Bac+3'],
            ['name' => 'Entrepreneur', 'domain' => 'Commerce', 'level_required' => 'Variable'],
            ['name' => 'Architecte', 'domain' => 'BTP', 'level_required' => 'Bac+5'],
        ];
        foreach ($careers as $c) {
            Career::firstOrCreate(['name' => $c['name']], $c);
        }

        $trainings = [
            ['name' => 'BTS Informatique', 'type' => 'BTS', 'institution' => 'Lycée Technique'],
            ['name' => 'Licence en Gestion', 'type' => 'Licence', 'institution' => 'Université'],
            ['name' => 'Master en Data Science', 'type' => 'Master', 'institution' => 'Université'],
            ['name' => 'Formation Entrepreneuriat', 'type' => 'Professionnelle', 'institution' => 'Centre de Formation'],
        ];
        foreach ($trainings as $t) {
            TrainingProgram::firstOrCreate(['name' => $t['name']], $t);
        }
    }
}
