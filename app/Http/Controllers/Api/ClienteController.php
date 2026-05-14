<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

/**
 * ClienteController
 *
 * Expone los endpoints RESTful para la gestión de clientes
 * bajo el prefijo /api/v1/clientes.
 *
 *  GET    /api/v1/clientes        -> index   (200 OK)
 *  POST   /api/v1/clientes        -> store   (201 Created / 422 Unprocessable)
 *  GET    /api/v1/clientes/{id}   -> show    (200 OK / 404 Not Found)
 */
class ClienteController extends Controller
{
    /**
     * Listar todos los clientes.
     */
    public function index(): JsonResponse
    {
        $clientes = Cliente::orderBy('id', 'desc')->get();

        return response()->json([
            'data'  => $clientes,
            'total' => $clientes->count(),
        ], Response::HTTP_OK);
    }

    /**
     * Registrar un nuevo cliente.
     * La validación (incluido unique en rut/email) se delega al FormRequest,
     * que devuelve 422 cuando corresponde.
     */
    public function store(StoreClienteRequest $request): JsonResponse
    {
        $cliente = Cliente::create($request->validated());

        return response()->json([
            'message' => 'Cliente creado correctamente.',
            'data'    => $cliente,
        ], Response::HTTP_CREATED); // 201
    }

    /**
     * Consultar un cliente específico por ID.
     */
    public function show(int $id): JsonResponse
    {
        $cliente = Cliente::find($id);

        if (! $cliente) {
            return response()->json([
                'message' => "Cliente con id {$id} no encontrado.",
            ], Response::HTTP_NOT_FOUND); // 404
        }

        return response()->json([
            'data' => $cliente,
        ], Response::HTTP_OK);
    }
}
