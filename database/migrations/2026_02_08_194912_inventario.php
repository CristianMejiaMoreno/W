<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // INVENTARIOS
        Schema::create('inventarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        // EQUIPOS
        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('numero_serie')->unique();
            $table->string('tipo_equipo');
            $table->string('estado');
            $table->timestamps();
            $table->softDeletes();
        });

        // REPUESTOS
        Schema::create('repuestos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // MOVIMIENTOS DE INVENTARIO
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventario_id')
                ->constrained('inventarios');

            $table->enum('tipo_movimiento', [
                'ENTRADA',
                'SALIDA',
                'ASIGNACION',
                'DEVOLUCION',
                'AJUSTE'
            ]);

            $table->foreignId('equipo_id')
                ->nullable()
                ->constrained('equipos');

            $table->foreignId('repuesto_id')
                ->nullable()
                ->constrained('repuestos');

            $table->integer('cantidad');
            $table->text('observacion')->nullable();

            $table->timestamps();
        });

        // MANTENIMIENTOS
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('equipo_id')
                ->constrained('equipos');

            $table->enum('tipo', ['PREVENTIVO', 'CORRECTIVO']);
            $table->text('descripcion');
            $table->date('fecha');

            $table->timestamps();
        });

        // MANTENIMIENTO_REPUESTO (PIVOT)
        Schema::create('mantenimiento_repuesto', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mantenimiento_id')
                ->constrained('mantenimientos')
                ->cascadeOnDelete();

            $table->foreignId('repuesto_id')
                ->constrained('repuestos');

            $table->integer('cantidad');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mantenimiento_repuesto');
        Schema::dropIfExists('mantenimientos');
        Schema::dropIfExists('movimientos_inventario');
        Schema::dropIfExists('repuestos');
        Schema::dropIfExists('equipos');
        Schema::dropIfExists('inventarios');
    }
};
