<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Esquema SoftCarn (Salsamentaria) — equivale al script Salsamentaria_BD_CORREGIDA.sql
 * y al modelo relacional (8 tablas). Reemplaza la migración "users" por defecto.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria_producto', function (Blueprint $t) {
            $t->id('id_categoria');
            $t->string('nombre', 50)->unique();
            $t->unsignedInteger('dias_alerta_vencimiento')->default(7);
        });

        Schema::create('tipo_medida', function (Blueprint $t) {
            $t->id('id_tipo_medida');
            $t->string('nombre', 30)->unique();
        });

        Schema::create('usuario', function (Blueprint $t) {
            $t->id('id_usuario');
            $t->string('documento', 20)->unique();
            $t->string('nombres', 80);
            $t->string('email', 100)->nullable()->unique();
            $t->string('password');
            $t->enum('rol', ['administrador', 'cajero'])->default('cajero');
            $t->enum('estado', ['activo', 'inactivo'])->default('activo');
            $t->rememberToken();
            $t->timestamp('fecha_creacion')->useCurrent();
        });

        Schema::create('cliente', function (Blueprint $t) {
            $t->id('id_cliente');
            $t->string('documento', 20)->nullable();
            $t->string('nombre', 80);
            $t->string('telefono', 20)->nullable();
            $t->string('email', 100)->nullable();
            $t->string('direccion', 120)->nullable();
            $t->timestamp('fecha_registro')->useCurrent();
        });

        Schema::create('producto', function (Blueprint $t) {
            $t->id('id_producto');
            $t->foreignId('id_categoria')->constrained('categoria_producto', 'id_categoria');
            $t->foreignId('id_tipo_medida')->constrained('tipo_medida', 'id_tipo_medida');
            $t->string('nombre', 80);
            $t->decimal('precio', 12, 2);
            $t->decimal('stock_actual', 12, 3)->default(0);
        });

        Schema::create('inventario', function (Blueprint $t) {
            $t->id('id_inventario');
            $t->foreignId('id_producto')->constrained('producto', 'id_producto');
            $t->foreignId('id_usuario')->constrained('usuario', 'id_usuario');
            $t->enum('tipo_movimiento', ['entrada', 'salida']);
            $t->decimal('cantidad', 12, 3);
            $t->timestamp('fecha_movimiento')->useCurrent();
            $t->date('fecha_vencimiento')->nullable(); // solo en entradas
            $t->string('observacion', 150)->nullable();
        });

        Schema::create('venta', function (Blueprint $t) {
            $t->id('id_venta');
            $t->foreignId('id_usuario')->constrained('usuario', 'id_usuario');
            $t->foreignId('id_cliente')->nullable()->constrained('cliente', 'id_cliente');
            $t->string('numero_factura', 20)->unique();
            $t->date('fecha');
            $t->time('hora');
            $t->decimal('subtotal', 12, 2)->default(0);
            $t->decimal('descuento', 12, 2)->default(0);
            $t->decimal('iva', 12, 2)->default(0);
            $t->decimal('total', 12, 2)->default(0);
        });

        Schema::create('detalle_venta', function (Blueprint $t) {
            $t->id('id_detalle');
            $t->foreignId('id_venta')->constrained('venta', 'id_venta')->cascadeOnDelete();
            $t->foreignId('id_producto')->constrained('producto', 'id_producto');
            $t->decimal('cantidad', 12, 3);
            $t->decimal('precio_unitario', 12, 2);
            $t->decimal('subtotal', 12, 2);
        });

        // Tablas de apoyo de Laravel (sesiones seguras en BD)
        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        foreach (['sessions', 'password_reset_tokens', 'detalle_venta', 'venta', 'inventario',
                  'producto', 'cliente', 'usuario', 'tipo_medida', 'categoria_producto'] as $tabla) {
            Schema::dropIfExists($tabla);
        }
    }
};
