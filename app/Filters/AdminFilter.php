<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    // RF12 / RF13 - somente admin; os demais voltam com mensagem de erro
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logado')) {
            return redirect()->to('/login')->with('erro', 'Acesso negado. Faça login para continuar.');
        }
        if (session()->get('tipo') !== 'admin') {
            return redirect()->to('/painel/produtos')->with('erro', 'Acesso restrito a administradores.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
