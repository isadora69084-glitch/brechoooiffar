<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nome', 'email', 'senha', 'telefone', 'tipo'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // RF04 - a senha sempre é gravada com password_hash
    protected $allowCallbacks = true;
    protected $beforeInsert   = ['hashPassword'];
    protected $beforeUpdate   = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['senha']) && $data['data']['senha'] !== '') {
            $data['data']['senha'] = password_hash($data['data']['senha'], PASSWORD_DEFAULT);
        } else {
            unset($data['data']['senha']); // não sobrescreve a senha se vier vazia
        }
        return $data;
    }
}
