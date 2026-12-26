<?php

use App\Livewire\Admin\AuditLogsViewer;
use App\Livewire\Admin\CounselorAssignments;
use App\Livewire\Admin\ParentLinksManagement;
use App\Livewire\Admin\ResourcesManagement;
use App\Livewire\Admin\UsersManagement;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Counselor\ValidationExperiences;
use App\Livewire\Parent\Notifications;
use App\Livewire\Student\AddAcademicResults;
use App\Livewire\Student\CapParcours;
use App\Livewire\Student\Dashboard as StudentDashboard;
use App\Livewire\Student\EstablishmentsList;
use App\Livewire\Student\Progression;
use App\Livewire\Student\QuizPlayer;
use App\Livewire\Student\Recommendations;
use App\Livewire\Student\ResourcesBrowser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.users');
        }
        if ($user->hasRole('conseiller')) {
            return redirect()->route('counselor.validation');
        }
        if ($user->hasRole('parent')) {
            return redirect()->route('parent.dashboard');
        }

        return redirect()->route('student.dashboard');
    })->name('dashboard');

    // Élève
    Route::middleware('role:eleve')->group(function () {
        Route::get('/eleve', StudentDashboard::class)->name('student.dashboard');
        Route::get('/eleve/resultats', AddAcademicResults::class)->name('student.results');
        Route::get('/eleve/cap-parcours', CapParcours::class)->name('student.cap-parcours');
        Route::get('/eleve/progression', Progression::class)->name('student.progression');
        Route::get('/eleve/recommandations', Recommendations::class)->name('student.recommendations');
        Route::get('/eleve/quiz', QuizPlayer::class)->name('student.quiz');
        Route::get('/eleve/etablissements', EstablishmentsList::class)->name('student.establishments');
        Route::get('/eleve/ressources', ResourcesBrowser::class)->name('student.resources');
    });

    // Conseiller
    Route::middleware('role:conseiller')->group(function () {
        Route::get('/conseiller/validation', ValidationExperiences::class)->name('counselor.validation');
    });

    // Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/utilisateurs', UsersManagement::class)->name('admin.users');
        Route::get('/admin/ressources', ResourcesManagement::class)->name('admin.resources');
        Route::get('/admin/liaisons-parents', ParentLinksManagement::class)->name('admin.parent-links');
        Route::get('/admin/affectations', CounselorAssignments::class)->name('admin.assignments');
        Route::get('/admin/audit', AuditLogsViewer::class)->name('admin.audit');
    });

    // Parent
    Route::middleware('role:parent')->group(function () {
        Route::get('/parent', function () {
            return view('parent.dashboard');
        })->name('parent.dashboard');
        Route::get('/parent/alertes', Notifications::class)->name('parent.notifications');
    });
});
