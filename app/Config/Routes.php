<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---------------------------------------------------------------------
// PÚBLICAS (vitrine e autenticação)
// ---------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('produto/(:num)', 'Home::produto/$1');

$routes->get('login', 'UsuarioController::login');
$routes->post('login', 'UsuarioController::autenticar');
$routes->get('cadastro', 'UsuarioController::cadastro');
$routes->post('cadastro', 'UsuarioController::salvar');
$routes->get('logout', 'UsuarioController::logout');

// RF07 (extra) - recuperação de senha por e-mail
$routes->get('recuperar-senha', 'UsuarioController::recuperarSenha');
$routes->post('recuperar-senha', 'UsuarioController::enviarRecuperacao');
$routes->get('redefinir-senha/(:segment)', 'UsuarioController::redefinirForm/$1');
$routes->post('redefinir-senha/(:segment)', 'UsuarioController::redefinir/$1');

// ---------------------------------------------------------------------
// ÁREA LOGADA (filter: auth)
// ---------------------------------------------------------------------
$routes->group('painel', ['filter' => 'auth'], static function ($routes) {
    $routes->get('produtos', 'ProdutoController::index');
    $routes->get('produtos/novo', 'ProdutoController::novo');
    $routes->post('produtos/salvar', 'ProdutoController::salvar');
    $routes->get('produtos/editar/(:num)', 'ProdutoController::editar/$1');
    $routes->post('produtos/atualizar/(:num)', 'ProdutoController::atualizar/$1');
    $routes->post('produtos/excluir/(:num)', 'ProdutoController::excluir/$1');
    $routes->post('produtos/status/(:num)', 'ProdutoController::status/$1');
    $routes->post('produtos/(:num)/fotos', 'ProdutoController::enviarFotos/$1');

    $routes->post('fotos/capa/(:num)', 'ProdutoController::definirCapa/$1');
    $routes->post('fotos/excluir/(:num)', 'ProdutoController::excluirFoto/$1');

    // RF06 - editar o próprio perfil
    $routes->get('perfil', 'PerfilController::editar');
    $routes->post('perfil/atualizar', 'PerfilController::atualizar');
});

// ---------------------------------------------------------------------
// ÁREA ADMIN (filter: auth + admin)
// ---------------------------------------------------------------------
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    foreach (['categorias' => 'CategoriaController', 'marcas' => 'MarcaController', 'usuarios' => 'AdminUsuarioController'] as $rota => $ctrl) {
        $routes->get($rota, $ctrl . '::index');
        $routes->get($rota . '/novo', $ctrl . '::novo');
        $routes->post($rota . '/salvar', $ctrl . '::salvar');
        $routes->get($rota . '/editar/(:num)', $ctrl . '::editar/$1');
        $routes->post($rota . '/atualizar/(:num)', $ctrl . '::atualizar/$1');
        $routes->post($rota . '/excluir/(:num)', $ctrl . '::excluir/$1');
    }
});
