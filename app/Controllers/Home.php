<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\FotoProdutoModel;
use App\Models\MarcaModel;
use App\Models\ProdutoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    // RF29, RF31, RF32, RF33, RF34 - vitrine pública
    public function index()
    {
        $model = new ProdutoModel();

        $categoria = (int) $this->request->getGet('categoria');
        $marca     = (int) $this->request->getGet('marca');
        $tamanho   = trim((string) $this->request->getGet('tamanho'));
        $estado    = (string) $this->request->getGet('estado');
        $busca     = trim((string) $this->request->getGet('q'));
        $ordem     = (string) $this->request->getGet('ordem');

        // RN01 / RN02: só disponíveis (e reservados, com selo)
        $model->comDetalhes()->whereIn('produtos.status', ['disponivel', 'reservado']);

        if ($categoria > 0) {
            $model->where('produtos.categoria_id', $categoria);
        }
        if ($marca > 0) {
            $model->where('produtos.marca_id', $marca);
        }
        if ($tamanho !== '') {
            $model->where('produtos.tamanho', $tamanho);
        }
        if (in_array($estado, ProdutoModel::ESTADOS, true)) {
            $model->where('produtos.estado_conservacao', $estado);
        }
        if ($busca !== '') {
            $model->like('produtos.titulo', $busca);
        }

        switch ($ordem) {
            case 'menor_preco':
                $model->orderBy('produtos.preco', 'ASC');
                break;
            case 'maior_preco':
                $model->orderBy('produtos.preco', 'DESC');
                break;
            default:
                $ordem = 'recentes';
                $model->orderBy('produtos.created_at', 'DESC');
        }
        $model->orderBy('produtos.id', 'DESC');

        $produtos = $model->paginate(12);

        $tamanhos = db_connect()->table('produtos')->select('tamanho')->distinct()
            ->whereIn('status', ['disponivel', 'reservado'])->orderBy('tamanho')->get()->getResultArray();

        return view('publico/vitrine', [
            'produtos'   => $produtos,
            'pager'      => $model->pager,
            'categorias' => (new CategoriaModel())->orderBy('nome')->findAll(),
            'marcas'     => (new MarcaModel())->orderBy('nome')->findAll(),
            'tamanhos'   => array_column($tamanhos, 'tamanho'),
            'filtros'    => compact('categoria', 'marca', 'tamanho', 'estado', 'busca', 'ordem'),
        ]);
    }

    // RF30 - detalhes do produto
    public function produto(int $id)
    {
        $produto = (new ProdutoModel())->comDetalhes()->where('produtos.id', $id)->first();
        if (! $produto) {
            throw PageNotFoundException::forPageNotFound('Produto não encontrado.');
        }

        return view('publico/produto', [
            'produto' => $produto,
            'fotos'   => (new FotoProdutoModel())->doProduto($id),
        ]);
    }
}
