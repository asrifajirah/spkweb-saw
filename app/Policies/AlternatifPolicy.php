<?php

namespace App\Policies;

use App\Models\Alternatif;
use App\Models\User;

class AlternatifPolicy
{
    public function view(User $user, Alternatif $alternatif): bool
    {
        return $user->id === $alternatif->user_id;
    }

    public function update(User $user, Alternatif $alternatif): bool
    {
        return $user->id === $alternatif->user_id;
    }

    public function delete(User $user, Alternatif $alternatif): bool
    {
        return $user->id === $alternatif->user_id;
    }
}
