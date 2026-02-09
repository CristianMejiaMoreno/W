<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('eventos', function (Blueprint $table) {
            $table->id();

            $table->date('fecha');
            $table->time('hora');

            $table->foreignId('cliente_id')
                ->constrained('clientes');

            $table->enum('tipo_servicio', [
                'MANTENIMIENTO',
                'ENTREGA_REPUESTOS',
                'ENTREGA_EQUIPO',
                'RETIRO_EQUIPO',
                'REVISION'
            ]);

            $table->text('observacion')->nullable();
            $table->string('estado')->default('PENDIENTE');

            $table->string('firma_cliente')->nullable();

            $table->timestamps();
        });

        Schema::create('evento_usuario', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evento_id')
                ->constrained('eventos')
                ->cascadeOnDelete();

            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();

            $table->timestamps();
        });

        Schema::create('ordenes_servicio', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evento_id')
                ->constrained('eventos')
                ->cascadeOnDelete();

            $table->foreignId('cliente_id')
                ->constrained('clientes');

            $table->enum('tipo', [
                'MANTENIMIENTO',
                'ENTREGA_REPUESTOS',
                'ENTREGA_EQUIPO',
                'RETIRO_EQUIPO',
                'REVISION'
            ]);

            $table->string('estado')->default('ABIERTA');
            $table->text('observacion')->nullable();

            $table->timestamp('fecha_inicio')->nullable();
            $table->timestamp('fecha_fin')->nullable();

            $table->timestamps();
        });

        Schema::create('os_mantenimientos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('orden_servicio_id')
                ->constrained('ordenes_servicio')
                ->cascadeOnDelete();

            $table->foreignId('equipo_id')
                ->constrained('equipos');

            $table->enum('tipo', ['PREVENTIVO', 'CORRECTIVO']);
            $table->text('descripcion');
            $table->date('fecha');

            $table->timestamps();
        });

        Schema::create('os_repuestos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('orden_servicio_id')
                ->constrained('ordenes_servicio')
                ->cascadeOnDelete();

            $table->foreignId('repuesto_id')
                ->constrained('repuestos');

            $table->integer('cantidad');

            $table->timestamps();
        });

        Schema::create('evidencias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('orden_servicio_id')
                ->constrained('ordenes_servicio')
                ->cascadeOnDelete();

            $table->string('ruta_foto');

            $table->timestamps();
        });

        Schema::create('os_campos_configurables', function (Blueprint $table) {
            $table->id();

            $table->string('codigo'); 
            $table->string('label');  
            $table->enum('tipo', [
                'text',
                'number',
                'date',
                'select',
                'checkbox',
                'textarea'
            ]);

            $table->boolean('requerido')->default(false);

            $table->enum('aplica_a', [
                'MANTENIMIENTO',
                'ENTREGA_REPUESTOS',
                'ENTREGA_EQUIPO',
                'RETIRO_EQUIPO',
                'REVISION'
            ]);

            $table->timestamps();
        });

        Schema::create('os_valores_campos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('orden_servicio_id')
                ->constrained('ordenes_servicio')
                ->cascadeOnDelete();

            $table->foreignId('campo_id')
                ->constrained('os_campos_configurables')
                ->cascadeOnDelete();

            $table->text('valor')->nullable();

            $table->timestamps();
        });

        Schema::create('os_campos_opciones', function (Blueprint $table) {
            $table->id();

            $table->foreignId('campo_id')
                ->constrained('os_campos_configurables')
                ->cascadeOnDelete();

            $table->string('valor'); 
            $table->string('label'); 

            $table->integer('orden')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('os_campos_opciones');
        Schema::dropIfExists('os_valores_campos');
        Schema::dropIfExists('os_campos_configurables');
        Schema::dropIfExists('evidencias');
        Schema::dropIfExists('os_repuestos');
        Schema::dropIfExists('os_mantenimientos');
        Schema::dropIfExists('ordenes_servicio');
        Schema::dropIfExists('evento_usuario');
        Schema::dropIfExists('eventos');
    }
};
