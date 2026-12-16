<?php

namespace App\Policies;

use App\Models\ResponBarang;
use App\Models\User;

class ResponBarangPolicy
{
    public function update(User $user, ResponBarang $responBarang): bool
    {
        return $user->id === $responBarang->user_id;
    }

    public function delete(User $user, ResponBarang $responBarang): bool
    {
        return $this->update($user, $responBarang);
    }
}
