<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

// RF06 - o usuário logado edita o próprio perfil
class PerfilController extends BaseController
{
    public function editar()
    {
        $usuario = (new UsuarioModel())->find(session()->get('id'));
        return view('perfil/editar', ['usuario' => $usuario]);
    }

    public function atualizar()
    {
        $id = (int) session()->get('id');

        $regras = [
            'nome'          => 'required|min_length[3]|max_length[120]',
            'email'         => "required|valid_email|max_length[150]|is_unique[usuarios.email,id,{$id}]",
            'telefone'      => 'required|regex_match[/^[0-9()+\-\s]{8,20}$/]',
            'senha'         => 'permit_empty|min_length[6]',
            'senha_confirm' => 'matches[senha]',
        ];
        $mensagens = [
            'nome'          => ['required' => 'Informe seu nome.', 'min_length' => 'O nome precisa ter ao menos 3 caracteres.'],
            'email'         => ['required' => 'Informe seu e-mail.', 'valid_email' => 'Informe um e-mail válido.', 'is_unique' => 'Este e-mail já está em uso.'],
            'telefone'      => ['required' => 'Informe seu telefone.', 'regex_match' => 'Telefone inválido. Use apenas números, com DDD.'],
            'senha'         => ['min_length' => 'A nova senha precisa ter ao menos 6 caracteres.'],
            'senha_confirm' => ['matches' => 'As senhas não conferem.'],
        ];

        if (! $this->validate($regras, $mensagens)) {
            return redirect()->back()->withInput()->with('erros', $this->validator->getErrors());
        }

        $dados = [
            'nome'     => trim($this->request->getPost('nome')),
            'email'    => trim($this->request->getPost('email')),
            'telefone' => trim($this->request->getPost('telefone')),
        ];
        $senha = (string) $this->request->getPost('senha');
        if ($senha !== '') {
            $dados['senha'] = $senha; // o Model aplica password_hash
        }

        (new UsuarioModel())->update($id, $dados);
        session()->set(['nome' => $dados['nome'], 'email' => $dados['email']]);

        return redirect()->to('/painel/perfil')->with('sucesso', 'Perfil atualizado com sucesso!');
    }
}
