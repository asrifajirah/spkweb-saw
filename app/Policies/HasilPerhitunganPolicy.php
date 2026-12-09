<?php

namespace App\Policies;

use App\Models\HasilPerhitungan;
use App\Models\User;

class HasilPerhitunganPolicy
{
    public function view(User $user, HasilPerhitungan $hasilPerhitungan): bool
    {
        return $user->id === $hasilPerhitungan->user_id;
    }

    public function delete(User $user, HasilPerhitungan $hasilPerhitungan): bool
    {
        return $user->id === $hasilPerhitungan->user_id;
    }
}
