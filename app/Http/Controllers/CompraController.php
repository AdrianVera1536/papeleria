<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;

class CompraController extends Controller
{
    public function index()
    {
        return view('compras.index', [
            'productos' => Producto::all(),
            'proveedores' => \App\Models\Proveedor::all(),
            'user' => auth()->user()
        ]);
    }

    public function store(Request $request)
    {
        // Validación básica
        $request->validate([
            'usuario_id' => 'required|integer',
            'proveedor_id' => 'required|integer',
            'fecha' => 'required|date',
            'productos' => 'required|array|min:1'
        ]);

        DB::beginTransaction();

        try {
            // Registrar compra
            $compra = Compra::create([
                'usuario_id' => $request->usuario_id,
                'proveedor_id' => $request->proveedor_id,
                'fecha' => $request->fecha,
                'total' => collect($request->productos)->sum('subtotal'),
            ]);

            // Registrar detalle
            foreach ($request->productos as $prod) {

                DB::table('compra_producto')->insert([
                    'compra_id' => $compra->id,
                    'producto_id' => $prod['producto_id'],
                    'cantidad' => $prod['cantidad'],
                    'precio_compra' => $prod['precio'],
                    'subtotal' => $prod['subtotal'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                // Actualizar inventario
                Producto::where('id', $prod['producto_id'])
                    ->increment('existencias', $prod['cantidad']);
            }

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
