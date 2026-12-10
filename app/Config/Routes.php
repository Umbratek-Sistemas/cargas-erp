<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ---- Público ----
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// ---- Área autenticada ----
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {

    $routes->get('dashboard', 'Dashboard::index');

    // Clientes
    $routes->get('clientes', 'Clientes::index');
    $routes->get('clientes/novo', 'Clientes::novo');
    $routes->post('clientes/salvar', 'Clientes::salvar');
    $routes->get('clientes/editar/(:num)', 'Clientes::editar/$1');
    $routes->post('clientes/atualizar/(:num)', 'Clientes::atualizar/$1');
    $routes->post('clientes/inativar/(:num)', 'Clientes::inativar/$1');
    $routes->post('clientes/ativar/(:num)', 'Clientes::ativar/$1');

    // Transportadoras
    $routes->get('transportadoras', 'Transportadoras::index');
    $routes->get('transportadoras/novo', 'Transportadoras::novo');
    $routes->post('transportadoras/salvar', 'Transportadoras::salvar');
    $routes->get('transportadoras/editar/(:num)', 'Transportadoras::editar/$1');
    $routes->post('transportadoras/atualizar/(:num)', 'Transportadoras::atualizar/$1');
    $routes->post('transportadoras/inativar/(:num)', 'Transportadoras::inativar/$1');
    $routes->post('transportadoras/ativar/(:num)', 'Transportadoras::ativar/$1');

    // Cargas
    $routes->get('cargas', 'Cargas::index');
    $routes->get('cargas/novo', 'Cargas::novo');
    $routes->post('cargas/salvar', 'Cargas::salvar');
    $routes->get('cargas/ver/(:num)', 'Cargas::ver/$1');
    $routes->get('cargas/editar/(:num)', 'Cargas::editar/$1');
    $routes->post('cargas/atualizar/(:num)', 'Cargas::atualizar/$1');
    $routes->post('cargas/status/(:num)', 'Cargas::atualizarStatus/$1');
    $routes->post('cargas/(:num)/notas-fiscais', 'Cargas::vincularNotaFiscal/$1');
    $routes->post('cargas/notas-fiscais/(:num)/remover', 'Cargas::removerNotaFiscal/$1');

    // Saldo & movimentações
    $routes->get('saldo', 'Saldo::index');
    $routes->get('saldo/extrato/(:segment)/(:num)', 'Saldo::extrato/$1/$2');
    $routes->post('saldo/ajuste', 'Saldo::ajuste');

    // Retiradas
    $routes->get('retiradas', 'Retiradas::index');
    $routes->get('retiradas/nova', 'Retiradas::nova');
    $routes->post('retiradas/salvar', 'Retiradas::salvar');
    $routes->post('retiradas/aprovar/(:num)', 'Retiradas::aprovar/$1');
    $routes->post('retiradas/rejeitar/(:num)', 'Retiradas::rejeitar/$1');
    $routes->post('retiradas/pagar/(:num)', 'Retiradas::pagar/$1');

    // Pendências
    $routes->get('pendencias', 'Pendencias::index');

    // Relatórios
    $routes->get('relatorios', 'Relatorios::index');
    $routes->get('relatorios/cargas', 'Relatorios::cargas');
    $routes->get('relatorios/financeiro', 'Relatorios::financeiro');

    // Histórico geral de operações
    $routes->get('historico', 'Historico::index');
});
