<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AppointmentPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return (bool) $user->role;
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $user->role === 'admin' || $user->role === 'vet' && $this->isAssociated($user, $appointment);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $user->role === 'admin' || $user->role === 'vet' && $this->isAssociated($user, $appointment);
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->role === 'admin';
    }

    public function assignVet(User $user): bool
    {
        return $user->role === 'admin';
    }

    protected function isAssociated(User $user, Appointment $appointment): bool
    {
        if ($appointment->vet_id !== null && $appointment->vet_id === $user->id) {
            return true;
        }

        return false;
    }
}
