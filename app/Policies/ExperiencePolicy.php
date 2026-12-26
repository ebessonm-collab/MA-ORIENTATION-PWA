<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Experience;

class ExperiencePolicy
{
    public function view(User $user, Experience $experience): bool
    {
        if ($user->id === $experience->user_id) {
            return true;
        }

        if ($user->hasRole('parent')) {
            return $user->children()
                ->where('users.id', $experience->user_id)
                ->wherePivot('status', 'validee')
                ->exists();
        }

        if ($user->hasRole('conseiller')) {
            return \DB::table('counselor_assignments')
                ->where('counselor_id', $user->id)
                ->where('student_id', $experience->user_id)
                ->where('status', 'active')
                ->exists();
        }

        return $user->hasRole('admin');
    }

    public function update(User $user, Experience $experience): bool
    {
        return $user->id === $experience->user_id && in_array($experience->status, ['draft', 'submitted']);
    }

    public function validate(User $user, Experience $experience): bool
    {
        if (!$user->hasRole('conseiller')) {
            return false;
        }

        return \DB::table('counselor_assignments')
            ->where('counselor_id', $user->id)
            ->where('student_id', $experience->user_id)
            ->where('status', 'active')
            ->exists();
    }
}
