<?php
// ARCHIVO: database/migrations/2024_01_01_000001_add_warehouse_to_users_and_create_products_movements.php
// Ejecuta DESPUÉS de la migración estándar de users.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('warehouse_id')->nullable()->after('email');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('stock')->default(0);
            $table->decimal('precio', 10, 2)->default(0);
            $table->timestamps();
        });

        // Tabla de movimientos de almacén
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->string('producto');           // nombre del producto involucrado
            $table->enum('tipo', ['entrada', 'salida']);
            $table->unsignedInteger('warehouse_id'); // almacén donde ocurre
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('aprobado')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movements');
        Schema::dropIfExists('products');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('warehouse_id');
        });
    }
};
