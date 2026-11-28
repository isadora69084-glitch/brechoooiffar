<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class UsuarioController extends BaseController
{
    public function login()
    {
        if (session()->get('logado')) {
            return redirect()->to('/painel/produtos');
        }
        return view('auth/login');
    }

    // RF02 + RF04
    public function autenticar()
    {
        $email = trim((string) $this->request->getPost('email'));
        $senha = (string) $this->request->getPost('senha');

        $usuario = $email !== '' ? (new UsuarioModel())->where('email', $email)->first() : null;

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session()->regenerate();
            session()->set([
                'id'     => $usuario['id'],
                'nome'   => $usuario['nome'],
                'email'  => $usuario['email'],
                'tipo'   => $usuario['tipo'],
                'logado' => true,
            ]);
            return redirect()->to('/painel/produtos')->with('sucesso', 'Bem-vindo(a), ' . $usuario['nome'] . '!');
        }

        return redirect()->to('/login')->withInput()->with('erro', 'E-mail ou senha incorretos.');
    }

    public function cadastro()
    {
        if (session()->get('logado')) {
            return redirect()->to('/painel/produtos');
        }
        return view('auth/cadastro');
    }

    // RF01 + RF05
    public function salvar()
    {
        $regras = [
            'nome'     => 'required|min_length[3]|max_length[120]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[usuarios.email]',
            'telefone' => 'required|regex_match[/^[0-9()+\-\s]{8,20}$/]',
            'senha'    => 'required|min_length[6]',
        ];
        $mensagens = [
            'nome'     => ['required' => 'Informe seu nome.', 'min_length' => 'O nome precisa ter ao menos 3 caracteres.'],
            'email'    => ['required' => 'Informe seu e-mail.', 'valid_email' => 'Informe um e-mail válido.', 'is_unique' => 'Este e-mail já está cadastrado.'],
            'telefone' => ['required' => 'Informe seu telefone.', 'regex_match' => 'Telefone inválido. Use apenas números, com DDD.'],
            'senha'    => ['required' => 'Informe uma senha.', 'min_length' => 'A senha precisa ter ao menos 6 caracteres.'],
        ];

        if (! $this->validate($regras, $mensagens)) {
            return redirect()->to('/cadastro')->withInput()->with('erros', $this->validator->getErrors());
        }

        (new UsuarioModel())->insert([
            'nome'     => trim($this->request->getPost('nome')),
            'email'    => trim($this->request->getPost('email')),
            'senha'    => $this->request->getPost('senha'),
            'telefone' => trim($this->request->getPost('telefone')),
            'tipo'     => 'vendedor', // RF01 - cadastro público sempre entra como vendedor
        ]);

        return redirect()->to('/login')->with('sucesso', 'Cadastro realizado! Faça login para continuar.');
    }

    // RF03
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('sucesso', 'Você saiu do sistema.');
    }

    // ------------------------------------------------------------------
    // RF07 (extra) - recuperação de senha por e-mail
    // ------------------------------------------------------------------
    public function recuperarSenha()
    {
        return view('auth/recuperar');
    }

    public function enviarRecuperacao()
    {
        $email   = trim((string) $this->request->getPost('email'));
        $usuario = $email !== '' ? (new UsuarioModel())->where('email', $email)->first() : null;
        $aviso   = 'Se o e-mail estiver cadastrado, enviamos um link para redefinir a senha.';
        $linkDev = null;

        if ($usuario) {
            $token = bin2hex(random_bytes(32));
            $db    = db_connect();
            $db->table('recuperacoes_senha')->where('usuario_id', $usuario['id'])->delete();
            $db->table('recuperacoes_senha')->insert([
                'usuario_id' => $usuario['id'],
                'token_hash' => hash('sha256', $token),
                'expira_em'  => date('Y-m-d H:i:s', time() + 3600),
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $link = site_url('redefinir-senha/' . $token);

            try {
                $mail = \Config\Services::email();
                $from = config('Email')->fromEmail ?: 'nao-responda@brecho.local';
                $mail->setFrom($from, 'Brechó Online');
                $mail->setTo($usuario['email']);
                $mail->setSubject('Recuperação de senha - Brechó Online');
                $mail->setMessage("Olá, {$usuario['nome']}!\n\nPara criar uma nova senha acesse o link abaixo (válido por 1 hora):\n{$link}\n\nSe não foi você, ignore este e-mail.");
                $enviado = $mail->send(false);
            } catch (\Throwable $e) {
                $enviado = false;
            }

            // Em desenvolvimento (sem SMTP configurado) mostramos o link na tela para testes.
            if (! $enviado && ENVIRONMENT === 'development') {
                $linkDev = $link;
            }
        }

        $redirect = redirect()->to('/recuperar-senha')->with('sucesso', $aviso);
        if ($linkDev) {
            $redirect->with('link_dev', $linkDev);
        }
        return $redirect;
    }

    public function redefinirForm(string $token)
    {
        if (! $this->tokenValido($token)) {
            return redirect()->to('/recuperar-senha')->with('erro', 'Link inválido ou expirado. Solicite novamente.');
        }
        return view('auth/redefinir', ['token' => $token]);
    }

    public function redefinir(string $token)
    {
        $registro = $this->tokenValido($token);
        if (! $registro) {
            return redirect()->to('/recuperar-senha')->with('erro', 'Link inválido ou expirado. Solicite novamente.');
        }

        $ok = $this->validate(
            ['senha' => 'required|min_length[6]', 'senha_confirm' => 'required|matches[senha]'],
            [
                'senha'         => ['required' => 'Informe a nova senha.', 'min_length' => 'A senha precisa ter ao menos 6 caracteres.'],
                'senha_confirm' => ['required' => 'Confirme a nova senha.', 'matches' => 'As senhas não conferem.'],
            ]
        );
        if (! $ok) {
            return redirect()->back()->with('erros', $this->validator->getErrors());
        }

        (new UsuarioModel())->update($registro['usuario_id'], ['senha' => $this->request->getPost('senha')]);
        db_connect()->table('recuperacoes_senha')->where('usuario_id', $registro['usuario_id'])->delete();

        return redirect()->to('/login')->with('sucesso', 'Senha alterada! Faça login com a nova senha.');
    }

    private function tokenValido(string $token): ?array
    {
        return db_connect()->table('recuperacoes_senha')
            ->where('token_hash', hash('sha256', $token))
            ->where('expira_em >=', date('Y-m-d H:i:s'))
            ->get()->getRowArray();
    }
}
