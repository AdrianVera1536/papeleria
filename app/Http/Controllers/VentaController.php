<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;

class VentaController extends Controller
{
    public function store(Request $request)
    {
        // 🔹 Recibir datos enviados por fetch() en formato JSON
        $data = $request->json()->all();

        // ===========================================
        // 1️⃣ Crear la venta
        // ===========================================
        $venta = Venta::create([
            'usuario_id' => $data['usuario_id'],
            'cliente_id' => $data['cliente_id'],
            'fecha'      => $data['fecha'],
            'total'      => $data['total'],
        ]);

        // ===========================================
        // 2️⃣ Registrar cada producto de la venta
        // ===========================================
        foreach ($data['productos'] as $item) {

            // Crear detalle (tu modelo debe tener relación detalles())
            $venta->detalles()->create([
                'producto_id' => $item['producto_id'],
                'cantidad'    => $item['cantidad'],
                'precio'      => $item['precio'],
                'subtotal'    => $item['subtotal'],
            ]);

            // ===========================================
            // 3️⃣ Restar existencias del inventario
            // ===========================================
            $producto = Producto::find($item['producto_id']);
            if ($producto) {
                $producto->existencias -= $item['cantidad'];
                $producto->save();
            }
        }

        // ===========================================
        // 4️⃣ Respuesta JSON al fetch()
        // ===========================================
        return response()->json([
            'success' => true,
            'message' => 'Venta registrada correctamente'
        ]);
    }
}
