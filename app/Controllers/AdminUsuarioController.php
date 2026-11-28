<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

// RF09 / RN07 / RN08 - CRUD de usuários (somente admin)
class AdminUsuarioController extends BaseController
{
    protected UsuarioModel $model;

    public function __construct()
    {
        $this->model = new UsuarioModel();
    }

    public function index()
    {
        $usuarios = db_connect()->table('usuarios u')
            ->select('u.*, (SELECT COUNT(*) FROM produtos p WHERE p.usuario_id = u.id) AS total_produtos', false)
            ->orderBy('u.nome')->get()->getResultArray();

        return view('usuarios/index', ['usuarios' => $usuarios]);
    }

    public function novo()
    {
        return view('usuarios/form');
    }

    public function salvar()
    {
        if (! $this->validate($this->regras(), $this->mensagens())) {
            return redirect()->back()->withInput()->with('erros', $this->validator->getErrors());
        }

        $this->model->insert($this->dados(true));
        return redirect()->to('/admin/usuarios')->with('sucesso', 'Usuário criado com sucesso!');
    }

    public function editar(int $id)
    {
        $usuario = $this->model->find($id);
        if (! $usuario) {
            return redirect()->to('/admin/usuarios')->with('erro', 'Usuário não encontrado.');
        }
        return view('usuarios/form', ['usuario' => $usuario]);
    }

    public function atualizar(int $id)
    {
        $usuario = $this->model->find($id);
        if (! $usuario) {
            return redirect()->to('/admin/usuarios')->with('erro', 'Usuário não encontrado.');
        }

        // evita o admin se rebaixar sozinho e deixar o sistema sem administrador
        if ($id === (int) session()->get('id') && $this->request->getPost('tipo') !== 'admin') {
            return redirect()->back()->withInput()->with('erro', 'Você não pode remover seu próprio perfil de administrador.');
        }

        if (! $this->validate($this->regras($id), $this->mensagens())) {
            return redirect()->back()->withInput()->with('erros', $this->validator->getErrors());
        }

        $this->model->update($id, $this->dados(false));

        if ($id === (int) session()->get('id')) {
            session()->set([
                'nome'  => trim($this->request->getPost('nome')),
                'email' => trim($this->request->getPost('email')),
            ]);
        }
        return redirect()->to('/admin/usuarios')->with('sucesso', 'Usuário atualizado com sucesso!');
    }

    public function excluir(int $id)
    {
        if (! $this->model->find($id)) {
            return redirect()->to('/admin/usuarios')->with('erro', 'Usuário não encontrado.');
        }

        // RN07 - o admin não pode excluir a si mesmo
        if ($id === (int) session()->get('id')) {
            return redirect()->to('/admin/usuarios')->with('erro', 'Você não pode excluir a sua própria conta.');
        }

        // RN08 - usuário com produtos não pode ser excluído
        $total = db_connect()->table('produtos')->where('usuario_id', $id)->countAllResults();
        if ($total > 0) {
            return redirect()->to('/admin/usuarios')
                ->with('erro', "Não é possível excluir: o usuário possui {$total} produto(s) cadastrado(s).");
        }

        $this->model->delete($id);
        return redirect()->to('/admin/usuarios')->with('sucesso', 'Usuário excluído com sucesso!');
    }

    // ------------------------------------------------------------------
    private function regras(?int $id = null): array
    {
        return [
            'nome'     => 'required|min_length[3]|max_length[120]',
            'email'    => $id
                ? "required|valid_email|max_length[150]|is_unique[usuarios.email,id,{$id}]"
                : 'required|valid_email|max_length[150]|is_unique[usuarios.email]',
            'telefone' => 'required|regex_match[/^[0-9()+\-\s]{8,20}$/]',
            'tipo'     => 'required|in_list[admin,vendedor]',
            'senha'    => $id ? 'permit_empty|min_length[6]' : 'required|min_length[6]',
        ];
    }

    private function mensagens(): array
    {
        return [
            'nome'     => ['required' => 'Informe o nome.', 'min_length' => 'O nome precisa ter ao menos 3 caracteres.'],
            'email'    => ['required' => 'Informe o e-mail.', 'valid_email' => 'Informe um e-mail válido.', 'is_unique' => 'Este e-mail já está cadastrado.'],
            'telefone' => ['required' => 'Informe o telefone.', 'regex_match' => 'Telefone inválido. Use apenas números, com DDD.'],
            'tipo'     => ['required' => 'Selecione o tipo.', 'in_list' => 'Tipo inválido.'],
            'senha'    => ['required' => 'Informe a senha.', 'min_length' => 'A senha precisa ter ao menos 6 caracteres.'],
        ];
    }

    private function dados(bool $criando): array
    {
        $dados = [
            'nome'     => trim((string) $this->request->getPost('nome')),
            'email'    => trim((string) $this->request->getPost('email')),
            'telefone' => trim((string) $this->request->getPost('telefone')),
            'tipo'     => (string) $this->request->getPost('tipo'),
        ];
        $senha = (string) $this->request->getPost('senha');
        if ($criando || $senha !== '') {
            $dados['senha'] = $senha;
        }
        return $dados;
    }
}
