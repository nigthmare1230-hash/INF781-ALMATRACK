<?php
// PARTE A — Punto 3: Seeder completo con roles, permisos y usuarios de prueba.
namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permisosWeb = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'registrar movimiento',
            'aprobar movimiento',
            'gestionar roles',
        ];

        foreach ($permisosWeb as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        $permisosApi = [
            'ver productos',        // distinto al permiso web con el mismo nombre
            'confirmar entrega',
        ];

        foreach ($permisosApi as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'api']);
        }


        $roleAdmin       = Role::firstOrCreate(['name' => 'admin',       'guard_name' => 'web']);
        $roleSupervisor  = Role::firstOrCreate(['name' => 'supervisor',  'guard_name' => 'web']);
        $roleAlmacenista = Role::firstOrCreate(['name' => 'almacenista', 'guard_name' => 'web']);


        $roleRepartidor = Role::firstOrCreate(['name' => 'repartidor', 'guard_name' => 'api']);


        $roleAdmin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        $roleSupervisor->syncPermissions([
            'ver productos',
            'editar productos',
            'registrar movimiento',
            'aprobar movimiento',
        ]);

        $roleAlmacenista->syncPermissions([
            'ver productos',
            'registrar movimiento',
        ]);

        $roleRepartidor->syncPermissions(
            Permission::where('guard_name', 'api')->get()
        );



        // --- ADMIN ---
        $admin = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name'         => 'Administrador AlmaTrack',
                'password'     => Hash::make('password'),
                'warehouse_id' => null,
            ]
        );
        $admin->assignRole($roleAdmin); // asigna rol del guard 'web'

        // --- SUPERVISOR ---
        $supervisor = User::firstOrCreate(
            ['email' => 'supervisor@test.com'],
            [
                'name'         => 'Supervisor AlmaTrack',
                'password'     => Hash::make('password'),
                'warehouse_id' => null,
            ]
        );
        $supervisor->assignRole($roleSupervisor);

        // --- ALMACENISTA (con warehouse_id = 1, requerido por la Policy) ---
        $almacenista = User::firstOrCreate(
            ['email' => 'almacenista@test.com'],
            [
                'name'         => 'Almacenista AlmaTrack',
                'password'     => Hash::make('password'),
                'warehouse_id' => 1, // <-- crítico para MovementPolicy (PARTE C)
            ]
        );
        $almacenista->assignRole($roleAlmacenista);

        // --- REPARTIDOR (guard api, se autentica con token Sanctum) ---
        $repartidor = User::firstOrCreate(
            ['email' => 'repartidor@test.com'],
            [
                'name'         => 'Repartidor AlmaTrack',
                'password'     => Hash::make('password'),
                'warehouse_id' => null,
            ]
        );
        
        $repartidor->roles()->attach($roleRepartidor->id);

        $token = $repartidor->createToken('repartidor-token')->plainTextToken;

        // =====================================================================
        // PRODUCTOS DE EJEMPLO
        // =====================================================================
        $productos = [
            ['nombre' => 'Caja de tornillos M8', 'descripcion' => 'Caja 100 unidades', 'stock' => 50,  'precio' => 25.50],
            ['nombre' => 'Taladro Bosch 500W',   'descripcion' => 'Taladro percutor',  'stock' => 10,  'precio' => 350.00],
            ['nombre' => 'Cable UTP Cat6',        'descripcion' => 'Rollo 100 metros',  'stock' => 200, 'precio' => 180.00],
            ['nombre' => 'Pintura látex blanca',  'descripcion' => 'Cubo 20 litros',    'stock' => 30,  'precio' => 95.00],
        ];

        foreach ($productos as $p) {
            Product::firstOrCreate(['nombre' => $p['nombre']], $p);
        }

        // =====================================================================
        // OUTPUT para el desarrollador
        // =====================================================================
        $this->command->info('');
        $this->command->info('✅ AlmaTrack — Seeder ejecutado correctamente');
        $this->command->info('');
        $this->command->info('👤 Usuarios creados:');
        $this->command->info('   admin@test.com       / password  → rol: admin');
        $this->command->info('   supervisor@test.com  / password  → rol: supervisor');
        $this->command->info('   almacenista@test.com / password  → rol: almacenista (warehouse_id=1)');
        $this->command->info('   repartidor@test.com  / password  → rol: repartidor (API)');
        $this->command->info('');
        $this->command->warn('🔑 TOKEN API del repartidor (guárdalo para pruebas):');
        $this->command->warn("   $token");
        $this->command->info('');
    }
}