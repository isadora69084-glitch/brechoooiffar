<?php

namespace App\Controllers;

use App\Models\CategoriaModel;

// RF09 / RF27 / RF28 - CRUD de categorias (somente admin)
class CategoriaController extends BaseController
{
    protected CategoriaModel $model;

    public function __construct()
    {
        $this->model = new CategoriaModel();
    }

    public function index()
    {
        $categorias = db_connect()->table('categorias c')
            ->select('c.*, (SELECT COUNT(*) FROM produtos p WHERE p.categoria_id = c.id) AS total_produtos', false)
            ->orderBy('c.nome')->get()->getResultArray();

        return view('categorias/index', ['categorias' => $categorias]);
    }

    public function novo()
    {
        return view('categorias/form');
    }

    public function salvar()
    {
        $dados = [
            'nome'      => trim((string) $this->request->getPost('nome')),
            'descricao' => trim((string) $this->request->getPost('descricao')),
        ];

        if (! $this->model->insert($dados)) {
            return redirect()->back()->withInput()->with('erros', $this->model->errors());
        }
        return redirect()->to('/admin/categorias')->with('sucesso', 'Categoria criada com sucesso!');
    }

    public function editar(int $id)
    {
        $categoria = $this->model->find($id);
        if (! $categoria) {
            return redirect()->to('/admin/categorias')->with('erro', 'Categoria não encontrada.');
        }
        return view('categorias/form', ['categoria' => $categoria]);
    }

    public function atualizar(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/admin/categorias')->with('erro', 'Categoria não encontrada.');
        }

        $dados = [
            'nome'      => trim((string) $this->request->getPost('nome')),
            'descricao' => trim((string) $this->request->getPost('descricao')),
        ];

        if (! $this->model->update($id, $dados)) {
            return redirect()->back()->withInput()->with('erros', $this->model->errors());
        }
        return redirect()->to('/admin/categorias')->with('sucesso', 'Categoria atualizada com sucesso!');
    }

    public function excluir(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/admin/categorias')->with('erro', 'Categoria não encontrada.');
        }

        // RF28 - integridade referencial
        $total = $this->model->totalProdutos($id);
        if ($total > 0) {
            return redirect()->to('/admin/categorias')
                ->with('erro', "Não é possível excluir: existem {$total} produto(s) vinculados a esta categoria.");
        }

        $this->model->delete($id);
        return redirect()->to('/admin/categorias')->with('sucesso', 'Categoria excluída com sucesso!');
    }
}
