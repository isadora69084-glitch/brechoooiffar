<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table            = 'produtos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // usuario_id é preenchido pelo controller (RF15), nunca pelo formulário
    protected $allowedFields = [
        'titulo', 'descricao', 'preco', 'tamanho', 'estado_conservacao',
        'status', 'categoria_id', 'marca_id', 'usuario_id',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public const ESTADOS = ['novo', 'seminovo', 'usado'];
    public const STATUS  = ['disponivel', 'reservado', 'vendido'];

    /** Regras de validação (RF19 / RN05). categoria_id e marca_id precisam existir. */
    public function regras(): array
    {
        return [
            'titulo'             => 'required|min_length[3]|max_length[150]',
            'descricao'          => 'permit_empty|max_length[5000]',
            'preco'              => 'required|numeric|greater_than[0]',
            'tamanho'            => 'required|max_length[20]',
            'estado_conservacao' => 'required|in_list[novo,seminovo,usado]',
            'categoria_id'       => 'required|is_natural_no_zero|is_not_unique[categorias.id]',
            'marca_id'           => 'required|is_natural_no_zero|is_not_unique[marcas.id]',
        ];
    }

    public function mensagens(): array
    {
        return [
            'titulo'       => ['required' => 'O título é obrigatório.', 'min_length' => 'O título precisa ter ao menos 3 caracteres.'],
            'preco'        => ['required' => 'Informe o preço.', 'numeric' => 'O preço deve ser numérico.', 'greater_than' => 'O preço deve ser maior que zero.'],
            'tamanho'      => ['required' => 'Informe o tamanho.'],
            'categoria_id' => ['required' => 'Selecione a categoria.', 'is_not_unique' => 'Categoria inexistente.', 'is_natural_no_zero' => 'Selecione a categoria.'],
            'marca_id'     => ['required' => 'Selecione a marca.', 'is_not_unique' => 'Marca inexistente.', 'is_natural_no_zero' => 'Selecione a marca.'],
            'estado_conservacao' => ['required' => 'Informe o estado de conservação.', 'in_list' => 'Estado de conservação inválido.'],
        ];
    }

    /** Base de consulta com categoria, marca, vendedor e foto de capa. */
    public function comDetalhes()
    {
        return $this->select(
            'produtos.*, categorias.nome AS categoria_nome, marcas.nome AS marca_nome, ' .
            'usuarios.nome AS vendedor_nome, usuarios.telefone AS vendedor_telefone, ' .
            '(SELECT f.caminho FROM fotos_produtos f WHERE f.produto_id = produtos.id ' .
            ' ORDER BY f.capa DESC, f.id ASC LIMIT 1) AS capa_caminho',
            false
        )
            ->join('categorias', 'categorias.id = produtos.categoria_id')
            ->join('marcas', 'marcas.id = produtos.marca_id')
            ->join('usuarios', 'usuarios.id = produtos.usuario_id');
    }
}
