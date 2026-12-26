<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Series;
use App\Models\Subject;
use App\Models\SubjectCoefficient;

class AcademicStructureSeeder extends Seeder
{
    public function run(): void
    {
        // Matières
        $subjectsData = [
            ['name' => 'Français', 'short_code' => 'FR'],
            ['name' => 'Mathématiques', 'short_code' => 'MATH'],
            ['name' => 'Anglais', 'short_code' => 'ANG'],
            ['name' => 'Histoire-Géographie', 'short_code' => 'HG'],
            ['name' => 'Physique-Chimie', 'short_code' => 'PC'],
            ['name' => 'SVT', 'short_code' => 'SVT'],
            ['name' => 'Philosophie', 'short_code' => 'PHILO'],
            ['name' => 'LV2', 'short_code' => 'LV2'],
            ['name' => 'EPS', 'short_code' => 'EPS'],
            ['name' => 'Dessin / Éducation Musicale', 'short_code' => 'ART'],
            ['name' => 'EDHC', 'short_code' => 'EDHC'],
        ];

        foreach ($subjectsData as $data) {
            Subject::firstOrCreate(['short_code' => $data['short_code']], $data);
        }

        $s = Subject::all()->keyBy('short_code');

        // Séries
        $seriesData = [
            ['code' => '3eme', 'name' => 'Troisième (Tronc commun)', 'stream' => 'general'],
            ['code' => '2A',   'name' => 'Seconde A', 'stream' => 'general'],
            ['code' => '2C',   'name' => 'Seconde C', 'stream' => 'general'],
            ['code' => 'A1',   'name' => 'Série A1', 'stream' => 'general'],
            ['code' => 'A2',   'name' => 'Série A2', 'stream' => 'general'],
            ['code' => 'C',    'name' => 'Série C - Sciences Mathématiques', 'stream' => 'general'],
            ['code' => 'D',    'name' => 'Série D - Sciences de la Vie et de la Terre', 'stream' => 'general'],
            ['code' => 'E',    'name' => 'Série E - Mathématiques et Technique', 'stream' => 'technique'],
            ['code' => 'F',    'name' => 'Série F - Technique industrielle', 'stream' => 'technique'],
            ['code' => 'G1',   'name' => 'Série G1 - Techniques administratives', 'stream' => 'technique'],
            ['code' => 'G2',   'name' => 'Série G2 - Techniques quantitatives de gestion', 'stream' => 'technique'],
        ];

        foreach ($seriesData as $data) {
            Series::firstOrCreate(['code' => $data['code']], $data);
        }

        $series = Series::all()->keyBy('code');

        // Coefficients officiels (extrait du document MENA 2021-2022)
        $coefficients = [
            // 3ème
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'FR',   'coef' => 4],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'MATH', 'coef' => 3],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'ANG',  'coef' => 2],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'HG',   'coef' => 2],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'PC',   'coef' => 2],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'SVT',  'coef' => 2],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'LV2',  'coef' => 1],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'EPS',  'coef' => 1],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'ART',  'coef' => 1],
            ['series' => '3eme', 'level' => '3eme', 'subject' => 'EDHC', 'coef' => 1],

            // 2nde A
            ['series' => '2A', 'level' => '2nde', 'subject' => 'FR',   'coef' => 4],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'ANG',  'coef' => 3],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'HG',   'coef' => 3],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'MATH', 'coef' => 3],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'LV2',  'coef' => 3],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'PC',   'coef' => 2],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'SVT',  'coef' => 2],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'EPS',  'coef' => 1],
            ['series' => '2A', 'level' => '2nde', 'subject' => 'ART',  'coef' => 1],

            // 2nde C
            ['series' => '2C', 'level' => '2nde', 'subject' => 'MATH', 'coef' => 5],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'PC',   'coef' => 4],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'FR',   'coef' => 3],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'ANG',  'coef' => 3],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'HG',   'coef' => 2],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'SVT',  'coef' => 2],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'LV2',  'coef' => 1],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'EPS',  'coef' => 1],
            ['series' => '2C', 'level' => '2nde', 'subject' => 'ART',  'coef' => 1],

            // 1ère A1
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'FR',   'coef' => 4],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'ANG',  'coef' => 4],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'HG',   'coef' => 3],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'LV2',  'coef' => 3],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'PHILO','coef' => 3],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'MATH', 'coef' => 3],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'PC',   'coef' => 1],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'SVT',  'coef' => 1],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'A1', 'level' => '1ere', 'subject' => 'ART',  'coef' => 1],

            // 1ère A2
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'FR',   'coef' => 4],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'ANG',  'coef' => 4],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'HG',   'coef' => 3],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'LV2',  'coef' => 3],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'PHILO','coef' => 3],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'MATH', 'coef' => 2],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'PC',   'coef' => 1],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'SVT',  'coef' => 1],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'A2', 'level' => '1ere', 'subject' => 'ART',  'coef' => 1],

            // 1ère C
            ['series' => 'C', 'level' => '1ere', 'subject' => 'MATH', 'coef' => 5],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'PC',   'coef' => 5],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'FR',   'coef' => 3],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'ANG',  'coef' => 2],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'HG',   'coef' => 2],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'PHILO','coef' => 2],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'SVT',  'coef' => 2],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'ART',  'coef' => 1],
            ['series' => 'C', 'level' => '1ere', 'subject' => 'LV2',  'coef' => 1, 'optional' => true],

            // 1ère D
            ['series' => 'D', 'level' => '1ere', 'subject' => 'SVT',  'coef' => 4],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'MATH', 'coef' => 4],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'PC',   'coef' => 4],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'FR',   'coef' => 3],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'ANG',  'coef' => 2],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'HG',   'coef' => 2],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'PHILO','coef' => 2],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'ART',  'coef' => 1],
            ['series' => 'D', 'level' => '1ere', 'subject' => 'LV2',  'coef' => 1, 'optional' => true],

            // Terminale A1
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'PHILO','coef' => 5],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'FR',   'coef' => 4],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'ANG',  'coef' => 4],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'MATH', 'coef' => 4],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'HG',   'coef' => 3],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'LV2',  'coef' => 3],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'SVT',  'coef' => 2],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'A1', 'level' => 'terminale', 'subject' => 'ART',  'coef' => 1],

            // Terminale A2
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'PHILO','coef' => 5],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'FR',   'coef' => 4],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'ANG',  'coef' => 4],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'MATH', 'coef' => 2],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'HG',   'coef' => 3],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'LV2',  'coef' => 3],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'SVT',  'coef' => 2],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'A2', 'level' => 'terminale', 'subject' => 'ART',  'coef' => 1],

            // Terminale C
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'MATH', 'coef' => 5],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'PC',   'coef' => 5],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'FR',   'coef' => 3],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'SVT',  'coef' => 2],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'HG',   'coef' => 2],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'PHILO','coef' => 2],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'ANG',  'coef' => 1],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'ART',  'coef' => 1],
            ['series' => 'C', 'level' => 'terminale', 'subject' => 'LV2',  'coef' => 1, 'optional' => true],

            // Terminale D
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'SVT',  'coef' => 4],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'MATH', 'coef' => 4],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'PC',   'coef' => 4],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'FR',   'coef' => 3],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'HG',   'coef' => 2],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'PHILO','coef' => 2],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'ANG',  'coef' => 1],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'EPS',  'coef' => 1],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'ART',  'coef' => 1],
            ['series' => 'D', 'level' => 'terminale', 'subject' => 'LV2',  'coef' => 1, 'optional' => true],
        ];

        foreach ($coefficients as $item) {
            SubjectCoefficient::updateOrCreate(
                [
                    'series_id'  => $series[$item['series']]->id,
                    'subject_id' => $s[$item['subject']]->id,
                    'level'      => $item['level'],
                ],
                [
                    'coefficient' => $item['coef'],
                    'is_optional' => $item['optional'] ?? false,
                ]
            );
        }
    }
}
