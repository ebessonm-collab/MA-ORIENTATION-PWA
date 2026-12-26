<?php

use App\Livewire\Admin\AuditLogsViewer;
use App\Livewire\Admin\CareersManagement;
use App\Livewire\Admin\CounselorAssignments;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\EstablishmentsManagement;
use App\Livewire\Admin\FormationsManagement;
use App\Livewire\Admin\ParentLinksManagement;
use App\Livewire\Admin\ResourcesManagement;
use App\Livewire\Admin\UsersManagement;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Counselor\Dashboard as CounselorDashboard;
use App\Livewire\Counselor\OrientationSessions;
use App\Livewire\Counselor\StudentDossier;
use App\Livewire\Counselor\StudentsList;
use App\Livewire\Counselor\ValidationExperiences;
use App\Livewire\Parent\Dashboard as ParentDashboard;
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
    return view('welcome');
})->name('home');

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
            return redirect()->route('admin.dashboard');
        }
        if ($user->hasRole('conseiller')) {
            return redirect()->route('counselor.dashboard');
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
        Route::get('/conseiller', CounselorDashboard::class)->name('counselor.dashboard');
        Route::get('/conseiller/eleves', StudentsList::class)->name('counselor.students');
        Route::get('/conseiller/eleves/{student}', StudentDossier::class)->name('counselor.student');
        Route::get('/conseiller/seances', OrientationSessions::class)->name('counselor.sessions');
        Route::get('/conseiller/validation', ValidationExperiences::class)->name('counselor.validation');
        Route::get('/conseiller/validations', ValidationExperiences::class)->name('counselor.validations');
    });

    // Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', AdminDashboard::class)->name('admin.dashboard');
        Route::get('/admin/utilisateurs', UsersManagement::class)->name('admin.users');
        Route::get('/admin/etablissements', EstablishmentsManagement::class)->name('admin.establishments');
        Route::get('/admin/formations', FormationsManagement::class)->name('admin.formations');
        Route::get('/admin/metiers', CareersManagement::class)->name('admin.careers');
        Route::get('/admin/ressources', ResourcesManagement::class)->name('admin.resources');
        Route::get('/admin/liaisons-parents', ParentLinksManagement::class)->name('admin.parent-links');
        Route::get('/admin/affectations', CounselorAssignments::class)->name('admin.assignments');
        Route::get('/admin/audit', AuditLogsViewer::class)->name('admin.audit');
    });

    // Parent
    Route::middleware('role:parent')->group(function () {
        Route::get('/parent', ParentDashboard::class)->name('parent.dashboard');
        Route::get('/parent/alertes', Notifications::class)->name('parent.notifications');
    });
});
