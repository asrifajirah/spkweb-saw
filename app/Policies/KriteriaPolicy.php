<?php

namespace App\Policies;

use App\Models\Kriteria;
use App\Models\User;

class KriteriaPolicy
{
    public function view(User $user, Kriteria $kriteria): bool
    {
        return $user->id === $kriteria->user_id;
    }

    public function update(User $user, Kriteria $kriteria): bool
    {
        return $user->id === $kriteria->user_id;
    }

    public function delete(User $user, Kriteria $kriteria): bool
    {
        return $user->id === $kriteria->user_id;
    }
}
