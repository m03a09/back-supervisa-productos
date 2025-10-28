<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::all();
        return response()->json($clientes);
    }

    /**
     * Create a new Cliente from validated request data and return it in a JSON response.
     *
     * Validates `nombre` (required, string, max 255), `email` (required, valid email, unique in `clientes`),
     * and `direccion` (required, string). On success returns JSON with a success message and the created Cliente.
     *
     * @param \Illuminate\Http\Request $request Incoming request containing `nombre`, `email`, and `direccion`.
     * @return \Illuminate\Http\JsonResponse JSON containing `message` and `cliente`; HTTP status 201.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes',
            'direccion' => 'required|string',
        ]);

        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'direccion' => $request->direccion,
        ]);

        return response()->json([
            'message' => 'Cliente creado exitosamente',
            'cliente' => $cliente
        ], 201);
    }

    public function show(Cliente $cliente)
    {
        return response()->json($cliente);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email,' . $cliente->id,
            'direccion' => 'required|string',
        ]);

        $cliente->update($request->all());

        return response()->json([
            'message' => 'Cliente actualizado',
            'cliente' => $cliente
        ]);
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return response()->json(['message' => 'Cliente eliminado']);
    }
}