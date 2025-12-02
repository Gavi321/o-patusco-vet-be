<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class VetPolicy
{
    use HandlesAuthorization;

    public function index(User $user): bool
    {
        return $user->role === 'admin';
    }
}
