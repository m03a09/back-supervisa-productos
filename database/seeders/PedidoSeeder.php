<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $clientes = Cliente::all();
        $productos = Producto::all();
        foreach ($clientes as $cliente) {
            for ($i = 0; $i < rand(1, 3); $i++) {
                $pedido = Pedido::create([
                    'cliente_id' => $cliente->id,
                    'total' => 0, 
                ]);
                $productosSeleccionados = $productos->random(rand(1, 5));
                $total = 0;
                foreach ($productosSeleccionados as $producto) {
                    $cantidad = rand(1, 3);
                    $precio = $producto->precio;

                    $pedido->productos()->attach($producto->id, [
                        'cantidad' => $cantidad,
                        'precio_unitario' => $precio,
                    ]);

                    $total += $cantidad * $precio;
                }
                $pedido->update(['total' => $total]);
            }
        }
    }
}
