<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    private const ESTADOS_VALIDOS = [
        'pendiente',
        'en_proceso',
        'enviado',
        'entregado'
    ];

    public function index()
    {
        $pedidos = Pedido::with('cliente', 'productos')->get();

        return response()->json($pedidos);
    }


    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            if (!isset($request->cliente_id) || !is_numeric($request->cliente_id)) {
                throw new \Exception("El campo 'cliente_id' es obligatorio y debe ser un número válido.");
            }
            $cliente = Cliente::find($request->cliente_id);
            if (!$cliente) {
                throw new \Exception("El cliente con ID {$request->cliente_id} no existe.");
            }
            if (!isset($request->productos) || !is_array($request->productos) || count($request->productos) === 0) {
                throw new \Exception("El campo 'productos' es obligatorio y debe ser un array con al menos un producto.");
            }
            foreach ($request->productos as $index => $item) {
                if (!isset($item['producto_id']) || !is_numeric($item['producto_id'])) {
                    throw new \Exception("El campo 'producto_id' es obligatorio en el producto #" . ($index + 1));
                }

                if (!isset($item['cantidad']) || !is_int($item['cantidad']) || $item['cantidad'] < 1) {
                    throw new \Exception("El campo 'cantidad' debe ser un entero >= 1 en el producto #" . ($index + 1));
                }

                $producto = Producto::find($item['producto_id']);
                if (!$producto) {
                    throw new \Exception("El producto con ID {$item['producto_id']} no existe (producto #" . ($index + 1) . ")");
                }

                if ($producto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para '{$producto->nombre}'. Disponible: {$producto->stock}, solicitado: {$item['cantidad']}");
                }
            }
            $pedido = Pedido::create([
                'cliente_id' => $request->cliente_id,
                'total' => 0,
            ]);
            $total = 0;
            foreach ($request->productos as $item) {
                $producto = Producto::find($item['producto_id']);
                $cantidad = $item['cantidad'];
                $precio = $producto->precio;
                $producto->decrement('stock', $cantidad);
                $pedido->productos()->attach($producto->id, [
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                ]);
                $total += $cantidad * $precio;
            }
            $pedido->update(['total' => $total]);
            DB::commit();

            return response()->json([
                'message' => 'Pedido creado exitosamente. Stock actualizado.',
                'pedido' => $pedido->load('cliente', 'productos')
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'message' => 'Error al crear el pedido',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function show(Pedido $pedido)
    {
        $pedido->load('cliente', 'productos');
        return response()->json($pedido);
    }


    public function destroy(Pedido $pedido)
    {
        $pedido->productos()->detach();
        $pedido->delete();
        return response()->json(['message' => 'Pedido eliminado']);
    }

    public function updateEstado(Request $request,$id,$estado)
    {
        if(!in_array($estado, self::ESTADOS_VALIDOS)){
            return response()->json([
                'message' => "El estado '{$estado}' no es valido",
                'estados_permitidos' => self::ESTADOS_VALIDOS
            ],422);
        }
        $pedido = Pedido::findOrFail($id);
        $estadoActual = $pedido->estado;
        if($estadoActual == $estado){
            return response()->json([
                'message' => "El pedido ya tiene este estado",
                'pedido' => $pedido
            ],200);
        }
        $pedido->estado = $estado;
        $pedido->save();
        return response()->json([
            'message' => "Estado del pedido actualizado correctamente",
            'pedido' => [
                'id' => $pedido->id,
                'estado_anterior' => $estadoActual,
                'estado_nuevo' => $pedido->estado,
                'updated_at' => $pedido->update_at
            ]
        ],200);
    }
    public function verPedidosPorEstado(Request $request){
        $estado = $request->query('estado');
        $query = Pedido::query();
        if($estado){
            if(!in_array($estado, self::ESTADOS_VALIDOS)){
                return response()->json([
                    'message' => "El estado '{$estado}' no es valido",
                    'estados_permitidos' => self::ESTADOS_VALIDOS
                ],422);
            }
            $query->where('estado',$estado);
        }
        $pedidos = $query->get();
        return response()->json([
            'message' => $estado ? "Pedidos con estado '{$estado}'": 'Todos los pedidos',
            'data' => $pedidos,
            'total' => $pedidos->count()
        ],200);
    }
}
