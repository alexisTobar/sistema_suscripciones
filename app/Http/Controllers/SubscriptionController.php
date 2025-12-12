<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription; // Importar Modelo

class SubscriptionController extends Controller
{
    // 1. Mostrar el Dashboard con la lista de clientes
    public function index() {
        // Traemos todos los clientes de la BD
        $suscripciones = Subscription::all();

        // Retornamos la vista enviándole los datos (compact)
        return view('dashboard', compact('suscripciones'));
    }

    // 2. Procesar el cobro (AJAX)
    public function cobrar(Request $request) {
        // Buscamos la suscripción por ID
        $suscripcion = Subscription::find($request->id);

        // Simulamos lógica de negocio (contacto con banco)
        // ... conectando con API Visa/Mastercard ...

        // Actualizamos el estado en BD
        $suscripcion->estado = 'activo';
        $suscripcion->prox_vencimiento = now()->addMonth(); // Sumamos 1 mes
        $suscripcion->save();

        return response()->json([
            'success' => true,
            'mensaje' => 'Cobro realizado a ' . $suscripcion->cliente,
            'nuevo_vencimiento' => $suscripcion->prox_vencimiento->format('Y-m-d')
        ]);
    }
}