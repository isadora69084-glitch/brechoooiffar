<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table            = 'categorias';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nome', 'descricao'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'nome'      => 'required|min_length[2]|max_length[100]',
        'descricao' => 'permit_empty|max_length[1000]',
    ];
    protected $validationMessages = [
        'nome' => ['required' => 'O nome da categoria é obrigatório.', 'min_length' => 'O nome precisa ter ao menos 2 caracteres.'],
    ];

    public function totalProdutos(int $id): int
    {
        return db_connect()->table('produtos')->where('categoria_id', $id)->countAllResults();
    }
}
