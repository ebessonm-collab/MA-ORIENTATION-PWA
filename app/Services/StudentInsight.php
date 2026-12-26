<?php

namespace App\Services;

use App\Models\AcademicResult;
use App\Models\Career;
use App\Models\CounselorNote;
use App\Models\EstablishmentProgram;
use App\Models\Experience;
use App\Models\OrientationSession;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentInsight
{
    public static function latestResult(User $student): ?AcademicResult
    {
        return AcademicResult::where('user_id', $student->id)
            ->orderByDesc('academic_year')
            ->orderByDesc('trimester')
            ->first();
    }

    public static function results(User $student, int $limit = 6): Collection
    {
        return AcademicResult::where('user_id', $student->id)
            ->with(['items.subject'])
            ->orderByDesc('academic_year')
            ->orderByDesc('trimester')
            ->take($limit)
            ->get();
    }

    public static function evolution(?AcademicResult $latest, ?AcademicResult $previous): ?float
    {
        if ($latest?->average === null || $previous?->average === null) {
            return null;
        }

        return round((float) $latest->average - (float) $previous->average, 2);
    }

    public static function assignedCounselor(User $student): ?User
    {
        $counselorId = DB::table('counselor_assignments')
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->value('counselor_id');

        return $counselorId ? User::find($counselorId) : null;
    }

    public static function assignedStudentIds(User $counselor): Collection
    {
        return DB::table('counselor_assignments')
            ->where('counselor_id', $counselor->id)
            ->where('status', 'active')
            ->pluck('student_id');
    }

    public static function isAssigned(User $counselor, User $student): bool
    {
        return DB::table('counselor_assignments')
            ->where('counselor_id', $counselor->id)
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->exists();
    }

    public static function parentCanView(User $parent, User $student): bool
    {
        return $parent->children()
            ->where('users.id', $student->id)
            ->wherePivot('status', 'validee')
            ->exists();
    }

    public static function recommendedFormations(User $student, int $limit = 4): Collection
    {
        $latest = self::latestResult($student);
        $average = $latest?->average ?? 0;
        $series = $latest?->series_code;

        return EstablishmentProgram::with('establishment')
            ->where(function ($query) use ($average) {
                $query->whereNull('min_average')->orWhere('min_average', '<=', $average);
            })
            ->compatibleWithSeries($series)
            ->orderByDesc('min_average')
            ->take($limit)
            ->get();
    }

    public static function recommendedCareers(User $student, int $limit = 4): Collection
    {
        $series = self::latestResult($student)?->series_code;

        return Career::query()
            ->whereNotNull('description')
            ->when($series, function ($query) use ($series) {
                $query->where(function ($inner) use ($series) {
                    $inner->whereNull('series_recommended')
                        ->orWhere('series_recommended', '')
                        ->orWhere('series_recommended', 'like', '%'.$series.'%');
                });
            })
            ->orderBy('name')
            ->take($limit)
            ->get();
    }

    public static function dashboard(User $student): array
    {
        $results = self::results($student);
        $latest = $results->first();
        $previous = $results->skip(1)->first();
        $validatedExperiences = Experience::where('user_id', $student->id)->where('status', 'validated')->count();
        $pendingExperiences = Experience::where('user_id', $student->id)->where('status', 'submitted')->count();
        $counselor = self::assignedCounselor($student);

        $notes = CounselorNote::with('counselor')
            ->where('student_id', $student->id)
            ->latest()
            ->get();

        $sessions = OrientationSession::with('counselor')
            ->where('student_id', $student->id)
            ->orderByDesc('scheduled_at')
            ->get();

        $goalCareer = self::recommendedCareers($student, 1)->first();

        return [
            'student' => $student,
            'results' => $results,
            'latestResult' => $latest,
            'previousResult' => $previous,
            'evolution' => self::evolution($latest, $previous),
            'validatedExperiences' => $validatedExperiences,
            'pendingExperiences' => $pendingExperiences,
            'experiences' => Experience::with('skills')->where('user_id', $student->id)->latest()->get(),
            'counselor' => $counselor,
            'notes' => $notes,
            'parentNotes' => $notes->where('visible_to_parent', true)->values(),
            'sessions' => $sessions,
            'upcomingSessions' => $sessions->where('status', 'planned')->sortBy('scheduled_at')->values(),
            'formations' => self::recommendedFormations($student),
            'careers' => self::recommendedCareers($student),
            'goalCareer' => $goalCareer,
        ];
    }

    public static function experienceStatusLabel(?string $status): string
    {
        return match ($status) {
            'validated' => 'Validée par un encadreur',
            'rejected' => 'Précision demandée',
            'submitted' => 'En attente de vérification',
            default => 'Brouillon',
        };
    }

    public static function experienceStatusClass(?string $status): string
    {
        return match ($status) {
            'validated' => 'badge-success',
            'rejected' => 'badge-danger',
            'submitted' => 'badge-warning',
            default => 'badge bg-slate-100 text-slate-600',
        };
    }
}
