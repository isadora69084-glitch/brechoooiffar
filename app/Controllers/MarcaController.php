<?php

namespace App\Controllers;

use App\Models\MarcaModel;

// RF09 / RF27 / RF28 - CRUD de marcas (somente admin)
class MarcaController extends BaseController
{
    protected MarcaModel $model;

    public function __construct()
    {
        $this->model = new MarcaModel();
    }

    public function index()
    {
        $marcas = db_connect()->table('marcas m')
            ->select('m.*, (SELECT COUNT(*) FROM produtos p WHERE p.marca_id = m.id) AS total_produtos', false)
            ->orderBy('m.nome')->get()->getResultArray();

        return view('marcas/index', ['marcas' => $marcas]);
    }

    public function novo()
    {
        return view('marcas/form');
    }

    public function salvar()
    {
        if (! $this->model->insert(['nome' => trim((string) $this->request->getPost('nome'))])) {
            return redirect()->back()->withInput()->with('erros', $this->model->errors());
        }
        return redirect()->to('/admin/marcas')->with('sucesso', 'Marca criada com sucesso!');
    }

    public function editar(int $id)
    {
        $marca = $this->model->find($id);
        if (! $marca) {
            return redirect()->to('/admin/marcas')->with('erro', 'Marca não encontrada.');
        }
        return view('marcas/form', ['marca' => $marca]);
    }

    public function atualizar(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/admin/marcas')->with('erro', 'Marca não encontrada.');
        }
        if (! $this->model->update($id, ['nome' => trim((string) $this->request->getPost('nome'))])) {
            return redirect()->back()->withInput()->with('erros', $this->model->errors());
        }
        return redirect()->to('/admin/marcas')->with('sucesso', 'Marca atualizada com sucesso!');
    }

    public function excluir(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/admin/marcas')->with('erro', 'Marca não encontrada.');
        }

        // RF28 - integridade referencial
        $total = $this->model->totalProdutos($id);
        if ($total > 0) {
            return redirect()->to('/admin/marcas')
                ->with('erro', "Não é possível excluir: existem {$total} produto(s) vinculados a esta marca.");
        }

        $this->model->delete($id);
        return redirect()->to('/admin/marcas')->with('sucesso', 'Marca excluída com sucesso!');
    }
}
