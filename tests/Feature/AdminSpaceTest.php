<?php

namespace Tests\Feature;

use App\Livewire\Admin\CareersManagement;
use App\Livewire\Admin\EstablishmentsManagement;
use App\Livewire\Admin\FormationsManagement;
use App\Livewire\Admin\ResourcesManagement;
use App\Livewire\Admin\UsersManagement;
use App\Models\Career;
use App\Models\Establishment;
use App\Models\Resource;
use App\Models\TrainingProgram;
use App\Models\User;
use Livewire\Livewire;
use Tests\TestCase;

class AdminSpaceTest extends TestCase
{
    public function test_admin_dashboard_shows_platform_kpis(): void
    {
        $admin = User::where('email', 'admin@ma-orientation.ci')->first();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tableau de bord Administrateur', false)
            ->assertSee('Utilisateurs totaux', false)
            ->assertSee('Établissements', false)
            ->assertSee((string) Establishment::count(), false)
            ->assertSee((string) TrainingProgram::count(), false)
            ->assertSee((string) Career::count(), false);
    }

    public function test_admin_can_create_and_update_a_user(): void
    {
        $admin = User::where('email', 'admin@ma-orientation.ci')->first();

        Livewire::actingAs($admin)
            ->test(UsersManagement::class)
            ->call('create')
            ->set('name', 'Nouveau Conseiller')
            ->set('email', 'nouveau.conseiller@ma-orientation.ci')
            ->set('password', 'password')
            ->set('role', 'conseiller')
            ->call('save')
            ->assertHasNoErrors();

        $user = User::where('email', 'nouveau.conseiller@ma-orientation.ci')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('conseiller'));

        Livewire::actingAs($admin)
            ->test(UsersManagement::class)
            ->call('edit', $user->id)
            ->set('name', 'Conseiller Modifié')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Conseiller Modifié', $user->fresh()->name);
    }

    public function test_admin_can_crud_establishments_formations_and_careers(): void
    {
        $admin = User::where('email', 'admin@ma-orientation.ci')->first();

        Livewire::actingAs($admin)
            ->test(EstablishmentsManagement::class)
            ->call('create')
            ->set('name', 'Institut Démo MAO')
            ->set('acronym', 'IDM')
            ->set('cityName', 'Abidjan')
            ->set('typeName', 'Grande École')
            ->call('save')
            ->assertHasNoErrors();

        $establishment = Establishment::where('name', 'Institut Démo MAO')->first();
        $this->assertNotNull($establishment);

        Livewire::actingAs($admin)
            ->test(EstablishmentsManagement::class)
            ->set('search', 'Institut Démo MAO')
            ->assertSee('Institut Démo MAO')
            ->call('edit', $establishment->id)
            ->set('cityName', 'Yamoussoukro')
            ->call('save');

        $this->assertSame('Yamoussoukro', $establishment->fresh()->city);

        Livewire::actingAs($admin)
            ->test(FormationsManagement::class)
            ->call('create')
            ->set('name', 'Licence Démo Orientation')
            ->set('domainName', 'Informatique')
            ->set('levelName', 'Bac+3')
            ->set('establishment_id', $establishment->id)
            ->call('save')
            ->assertHasNoErrors();

        $training = TrainingProgram::where('name', 'Licence Démo Orientation')->first();
        $this->assertNotNull($training);

        Livewire::actingAs($admin)
            ->test(CareersManagement::class)
            ->call('create')
            ->set('name', 'Conseiller Démo Métier')
            ->set('domainName', 'Éducation')
            ->set('level_required', 'Bac+3')
            ->set('series_recommended', 'A1,A2')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertTrue(Career::where('name', 'Conseiller Démo Métier')->exists());

        Livewire::actingAs($admin)
            ->test(FormationsManagement::class)
            ->call('delete', $training->id);

        $this->assertFalse(TrainingProgram::where('name', 'Licence Démo Orientation')->exists());
    }

    public function test_admin_can_create_and_filter_resources(): void
    {
        $admin = User::where('email', 'admin@ma-orientation.ci')->first();

        Livewire::actingAs($admin)
            ->test(ResourcesManagement::class)
            ->call('create')
            ->set('title', 'Guide démo orientation')
            ->set('description', 'Ressource de test pour l\'administration.')
            ->set('type', 'article')
            ->set('category', 'orientation')
            ->call('save')
            ->assertHasNoErrors()
            ->set('search', 'Guide démo orientation')
            ->assertSee('Guide démo orientation');

        $this->assertTrue(Resource::where('title', 'Guide démo orientation')->exists());
    }

    public function test_student_cannot_open_admin_modules(): void
    {
        $student = User::where('email', 'eleve@ma-orientation.ci')->first();

        $this->actingAs($student)->get('/admin')->assertForbidden();
        $this->actingAs($student)->get('/admin/etablissements')->assertForbidden();
    }
}
