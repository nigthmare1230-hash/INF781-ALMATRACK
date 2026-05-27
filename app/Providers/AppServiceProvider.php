<?php
// ARCHIVO: app/Providers/AppServiceProvider.php
// PARTE C — Registro de la MovementPolicy.
// En Laravel 13 con autodiscovery activo, la policy se detecta automáticamente
// si el modelo y la policy siguen las convenciones de nombres.
// Este archivo muestra el registro explícito como alternativa y documentación.

namespace App\Providers;

use App\Models\Movement;
use App\Policies\MovementPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * PARTE C — Punto 9: Registro explícito de la Policy.
     *
     * Laravel 13 puede detectar automáticamente la policy si:
     * - El modelo está en App\Models\Movement
     * - La policy está en App\Policies\MovementPolicy
     *
     * El registro explícito aquí garantiza que siempre funcione,
     * independientemente de la configuración de autodiscovery.
     */
    public function boot(): void
    {
        // Registro explícito de la Policy (PARTE C)
        Gate::policy(Movement::class, MovementPolicy::class);

        // Configurar paginación para usar la vista simple de Tailwind/Blade
        \Illuminate\Pagination\Paginator::useBootstrap();
    }
}
