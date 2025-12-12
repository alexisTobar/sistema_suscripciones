<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::create('subscriptions', function (Blueprint $table) {
        $table->id();
        $table->string('cliente');       // Nombre del cliente
        $table->string('plan');          // Ej: Basic, Pro, Enterprise
        $table->decimal('precio', 10, 2); // Cuánto paga
        $table->string('estado');        // 'activo' o 'vencido'
        $table->date('prox_vencimiento'); // Fecha de corte
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
}
