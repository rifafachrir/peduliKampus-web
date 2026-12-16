<?php

namespace App\Policies;

use App\Models\LaporanBarang;
use App\Models\User;

class LaporanBarangPolicy
{
    public function update(User $user, LaporanBarang $laporanBarang): bool
    {
        return $user->id === $laporanBarang->user_id;
    }

    public function delete(User $user, LaporanBarang $laporanBarang): bool
    {
        return $this->update($user, $laporanBarang);
    }

    public function bump(User $user, LaporanBarang $laporanBarang): bool
    {
        return $this->update($user, $laporanBarang);
    }
}
