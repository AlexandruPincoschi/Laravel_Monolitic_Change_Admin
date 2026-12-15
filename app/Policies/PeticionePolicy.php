<?php

namespace App\Policies;

use App\Models\Peticione;
use App\Models\User;

class PeticionePolicy
{
    /** El admin (role 2) puede hacer cualquier acción; null deja decidir al resto de métodos. */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role == 2) {
            return true;
        }
        return null;
    }

    public function view(User $user, Peticione $peticione): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    /** Usuario normal: solo puede editar SUS peticiones. */
    public function update(User $user, Peticione $peticione): bool
    {
        return $user->role == 1 && $peticione->user_id == $user->id;
    }

    /** Usuario normal: solo puede borrar SUS peticiones. */
    public function delete(User $user, Peticione $peticione): bool
    {
        return $user->role == 1 && $peticione->user_id == $user->id;
    }
}
