<?php

namespace App\Services;
use App\Models\Cliente;

class ClienteService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }

    public function list($q)
    {
        $query = Cliente::query();

        if (!empty($q)) {
            $query->where(function ($subQuery) use ($q) {
                $subQuery->where('nombre', 'LIKE', '%' . $q . '%')
                         ->orWhere('numero_documento', 'LIKE', '%' . $q . '%')
                         ->orWhere('email', 'LIKE', '%' . $q . '%')
                         ->orWhere('telefono', 'LIKE', '%' . $q . '%');
            });
        }

        return $query->orderBy('nombre', 'ASC')->get();
    }

    public function getById($id)
    {
        return Cliente::find($id);
    }

    public function create(array $data)
    {
        return Cliente::create($data);
    }
    
    public function update($id, array $data): ?Cliente
    {
        $cliente = Cliente::find($id);
        if ($cliente) {
            $cliente->update($data);
            return $cliente;
        }
        return null;
    }

    public function delete($id): bool
    {
        $cliente = Cliente::find($id);
        if ($cliente) {
            $cliente->delete();
            return true;
        }
        return false;
    }
}
