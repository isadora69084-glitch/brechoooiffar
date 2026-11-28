<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    // RF08 / RF13 - áreas restritas só para usuários autenticados
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logado')) {
            return redirect()->to('/login')->with('erro', 'Acesso negado. Faça login para continuar.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
