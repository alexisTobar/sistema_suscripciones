<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
   public function run(): void
{
    // Cliente 1: Al día
    DB::table('subscriptions')->insert([
        'cliente' => 'Juan Pérez',
        'plan' => 'Pro',
        'precio' => 15000,
        'estado' => 'activo',
        'prox_vencimiento' => '2025-01-15'
    ]);

    // Cliente 2: Vencido (A este le cobraremos en el ejercicio)
    DB::table('subscriptions')->insert([
        'cliente' => 'Empresa ACME',
        'plan' => 'Enterprise',
        'precio' => 50000,
        'estado' => 'vencido',
        'prox_vencimiento' => '2024-11-30'
    ]);

    // Cliente 3: Vencido
    DB::table('subscriptions')->insert([
        'cliente' => 'Maria Tech',
        'plan' => 'Basic',
        'precio' => 5000,
        'estado' => 'vencido',
        'prox_vencimiento' => '2024-12-01'
    ]);
}
}
