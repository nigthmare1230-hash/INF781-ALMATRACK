<?php


namespace App\Policies;

use App\Models\Movement;
use App\Models\User;

class MovementPolicy
{

    public function aprobar(User $user, Movement $movement): bool
    {
        // Verifica el permiso formal en el guard 'web'
        return $user->can('aprobar movimiento');
    }


    public function crear(User $user, Movement $movement): bool
    {
        if ($user->can('registrar movimiento') && !$user->hasRole('almacenista')) {
            return true;
        }


        if ($user->hasRole('almacenista')) {
            return $user->can('registrar movimiento')
                && $user->warehouse_id === $movement->warehouse_id;
        }

        return false;
    }

    public function viewAny(User $user): bool
    {
        return $user->can('ver productos');
    }

    public function view(User $user, Movement $movement): bool
    {
        return $user->can('ver productos');
    }
}
