<?php

namespace App\Services;

use App\Models\User;
use App\Models\Badge;
use Illuminate\Support\Facades\DB;

class GamificationService
{
    /**
     * Attribue des points de façon idempotente.
     * Si une récompense avec le même reference_type + reference_id existe déjà, elle n'est pas doublée.
     */
    public static function awardPoints(
        User $user,
        int $points,
        string $reason,
        ?string $referenceType = null,
        ?int $referenceId = null
    ): bool {
        if ($referenceType && $referenceId) {
            $exists = DB::table('user_points')
                ->where('user_id', $user->id)
                ->where('reference_type', $referenceType)
                ->where('reference_id', $referenceId)
                ->exists();

            if ($exists) {
                return false; // déjà attribué
            }
        }

        try {
            DB::table('user_points')->insert([
                'user_id' => $user->id,
                'points' => $points,
                'reason' => $reason,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Contrainte unique violée → déjà attribué
            if ($e->getCode() === '23000') {
                return false;
            }
            throw $e;
        }

        self::checkBadges($user);
        return true;
    }

    public static function checkBadges(User $user): void
    {
        $total = DB::table('user_points')->where('user_id', $user->id)->sum('points');
        $earnedIds = $user->badges()->pluck('badges.id')->toArray();

        $available = Badge::where('points_required', '<=', $total)
            ->whereNotIn('id', $earnedIds)
            ->get();

        foreach ($available as $badge) {
            $user->badges()->attach($badge->id, ['earned_at' => now()]);
        }
    }
}
