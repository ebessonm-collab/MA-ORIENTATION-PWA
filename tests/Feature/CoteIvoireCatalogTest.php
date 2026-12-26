<?php

namespace Tests\Feature;

use App\Livewire\Student\EstablishmentsList;
use App\Livewire\Student\Recommendations;
use App\Livewire\Student\ResourcesBrowser;
use App\Models\Career;
use App\Models\Establishment;
use App\Models\EstablishmentProgram;
use App\Models\Resource;
use App\Models\TrainingProgram;
use App\Models\User;
use Database\Seeders\CoteIvoireCatalogSeeder;
use Livewire\Livewire;
use Tests\TestCase;

class CoteIvoireCatalogTest extends TestCase
{
    public function test_catalog_seeds_universities_formations_careers_and_opportunities(): void
    {
        $this->assertGreaterThanOrEqual(30, Establishment::count());
        $this->assertGreaterThanOrEqual(40, EstablishmentProgram::count());
        $this->assertGreaterThanOrEqual(40, TrainingProgram::count());
        $this->assertGreaterThanOrEqual(35, Career::count());
        $this->assertGreaterThanOrEqual(20, Resource::count());

        foreach ([
            'Université Félix Houphouët-Boigny (UFHB)',
            'Université Nangui Abrogoua (UNA)',
            'Université Alassane Ouattara (UAO)',
            'Université Jean Lorougnon Guédé (UJLoG)',
            'Université Peleforo Gon Coulibaly (UPGC)',
            'Université de Man (UMan)',
            'Université Polytechnique de San-Pédro (USP)',
            'Université de Bondoukou (UBO)',
            'Université Virtuelle de Côte d\'Ivoire (UVCI)',
            'Institut National Polytechnique Félix Houphouët-Boigny (INP-HB)',
            'École Supérieure Africaine des TIC (ESATIC)',
            'Université Internationale de Grand-Bassam (IUGB)',
        ] as $name) {
            $this->assertTrue(
                Establishment::where('name', $name)->exists(),
                "L'établissement {$name} doit être présent dans le catalogue."
            );
        }

        $this->assertTrue(Career::where('name', 'Data Scientist')->exists());
        $this->assertTrue(Resource::where('title', 'Concours d\'entrée INP-HB')->exists());
        $this->assertTrue(Resource::where('title', 'Orientation post-BAC MESRS')->exists());
    }

    public function test_catalog_seeder_is_idempotent(): void
    {
        $counts = [
            'establishments' => Establishment::count(),
            'programs' => EstablishmentProgram::count(),
            'trainings' => TrainingProgram::count(),
            'careers' => Career::count(),
            'resources' => Resource::count(),
        ];

        $this->seed(CoteIvoireCatalogSeeder::class);

        $this->assertSame($counts['establishments'], Establishment::count());
        $this->assertSame($counts['programs'], EstablishmentProgram::count());
        $this->assertSame($counts['trainings'], TrainingProgram::count());
        $this->assertSame($counts['careers'], Career::count());
        $this->assertSame($counts['resources'], Resource::count());
    }

    public function test_student_can_browse_and_filter_the_enriched_catalog(): void
    {
        $user = User::where('email', 'eleve@ma-orientation.ci')->first();
        $this->assertNotNull($user);

        $this->actingAs($user)
            ->get('/eleve/etablissements')
            ->assertOk()
            ->assertSee('Université Félix Houphouët-Boigny (UFHB)', false)
            ->assertSee('Toutes les villes', false)
            ->assertSee('Tous les types', false);

        Livewire::actingAs($user)
            ->test(EstablishmentsList::class)
            ->set('search', 'UVCI')
            ->assertSee('Université Virtuelle de Côte d\'Ivoire (UVCI)');

        Livewire::actingAs($user)
            ->test(EstablishmentsList::class)
            ->set('city', 'Bouaké')
            ->assertSee('Université Alassane Ouattara (UAO)')
            ->assertDontSee('Université de Man (UMan)');

        Livewire::actingAs($user)
            ->test(EstablishmentsList::class)
            ->set('search', 'ESATIC')
            ->assertSee('École Supérieure Africaine des TIC (ESATIC)')
            ->assertDontSee('PIGIER Côte d\'Ivoire');

        $this->actingAs($user)
            ->get('/eleve/recommandations')
            ->assertOk()
            ->assertSee('Formations potentiellement compatibles', false)
            ->assertSee('Métiers à explorer', false);

        Livewire::actingAs($user)
            ->test(Recommendations::class)
            ->set('careerSearch', 'Ingénieur Informatique')
            ->assertSee('Ingénieur Informatique');

        Livewire::actingAs($user)
            ->test(Recommendations::class)
            ->set('careerDomain', 'Santé')
            ->assertSee('Médecin')
            ->assertDontSee('Transitaire');

        $this->actingAs($user)
            ->get('/eleve/ressources')
            ->assertOk()
            ->assertSee('Ressources et opportunités', false)
            ->assertSee('Affichage de', false);

        Livewire::actingAs($user)
            ->test(ResourcesBrowser::class)
            ->set('search', 'Orientation post-BAC')
            ->assertSee('Orientation post-BAC MESRS');

        Livewire::actingAs($user)
            ->test(ResourcesBrowser::class)
            ->set('search', 'ESATIC')
            ->assertSee('Concours d\'entrée ESATIC');

        Livewire::actingAs($user)
            ->test(ResourcesBrowser::class)
            ->set('search', 'Campus France')
            ->assertSee('Campus France Côte d\'Ivoire')
            ->assertDontSee('Concours INFAS');
    }
}
