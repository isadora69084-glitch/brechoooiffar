<?php

namespace App\Models;

use CodeIgniter\Model;

class MarcaModel extends Model
{
    protected $table            = 'marcas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nome'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nome' => 'required|min_length[2]|max_length[100]',
    ];
    protected $validationMessages = [
        'nome' => ['required' => 'O nome da marca é obrigatório.', 'min_length' => 'O nome precisa ter ao menos 2 caracteres.'],
    ];

    public function totalProdutos(int $id): int
    {
        return db_connect()->table('produtos')->where('marca_id', $id)->countAllResults();
    }
}
