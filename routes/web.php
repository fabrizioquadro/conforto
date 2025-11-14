<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\EntregaController;
use App\Http\Controllers\RecolherController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\LavagemController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\ImprimirController;
use App\Http\Controllers\EntregadorController;
use App\Http\Controllers\ContaPagarController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [LoginController::class, 'index'])->name('index');
Route::get('/esqueceu_senha', [LoginController::class, 'esqueceu_senha'])->name('esqueceu_senha');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/recuperar_senha', [LoginController::class, 'recuperar_senha'])->name('recuperar_senha');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/perfil', [DashboardController::class, 'perfil'])->name('perfil');
    Route::post('/perfil/atualizar_foto', [DashboardController::class, 'atualizar_foto'])->name('perfil.atualizar_foto');
    Route::post('/perfil/update', [DashboardController::class, 'update'])->name('perfil.update');
    Route::post('/perfil/alterar_senha', [DashboardController::class, 'alterar_senha'])->name('perfil.alterar_senha');
    Route::get('/perfil/resetar_foto', [DashboardController::class, 'resetar_foto'])->name('perfil.resetar_foto');

    Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios');
    Route::get('/usuarios/adicionar', [UsuarioController::class, 'adicionar'])->name('usuarios.adicionar');
    Route::get('/usuarios/editar/{id}', [UsuarioController::class, 'editar'])->name('usuarios.editar');
    Route::get('/usuarios/excluir/{id}', [UsuarioController::class, 'excluir'])->name('usuarios.excluir');
    Route::get('/usuarios/alterar_senha/{id}', [UsuarioController::class, 'alterar_senha'])->name('usuarios.alterar_senha');
    Route::post('/usuarios/insert', [UsuarioController::class, 'insert'])->name('usuarios.insert');
    Route::post('/usuarios/update', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::post('/usuarios/delete', [UsuarioController::class, 'delete'])->name('usuarios.delete');
    Route::post('/usuarios/update_senha', [UsuarioController::class, 'update_senha'])->name('usuarios.update_senha');

    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes');
    Route::get('/clientes/adicionar', [ClienteController::class, 'adicionar'])->name('clientes.adicionar');
    Route::get('/clientes/editar/{id}', [ClienteController::class, 'editar'])->name('clientes.editar');
    Route::get('/clientes/excluir/{id}', [ClienteController::class, 'excluir'])->name('clientes.excluir');
    Route::post('/clientes/insert', [ClienteController::class, 'insert'])->name('clientes.insert');
    Route::post('/clientes/update', [ClienteController::class, 'update'])->name('clientes.update');
    Route::post('/clientes/delete', [ClienteController::class, 'delete'])->name('clientes.delete');

    Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos');
    Route::get('/produtos/adicionar', [ProdutoController::class, 'adicionar'])->name('produtos.adicionar');
    Route::get('/produtos/editar/{id}', [ProdutoController::class, 'editar'])->name('produtos.editar');
    Route::get('/produtos/excluir/{id}', [ProdutoController::class, 'excluir'])->name('produtos.excluir');
    Route::get('/produtos/visualizar/{id}', [ProdutoController::class, 'visualizar'])->name('produtos.visualizar');
    Route::post('/produtos/insert', [ProdutoController::class, 'insert'])->name('produtos.insert');
    Route::post('/produtos/update', [ProdutoController::class, 'update'])->name('produtos.update');
    Route::post('/produtos/delete', [ProdutoController::class, 'delete'])->name('produtos.delete');

    Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos');
    Route::get('/pedidos/adicionar', [PedidoController::class, 'adicionar'])->name('pedidos.adicionar');
    Route::get('/pedidos/editar/{id}', [PedidoController::class, 'editar'])->name('pedidos.editar');
    Route::get('/pedidos/excluir/{id}', [PedidoController::class, 'excluir'])->name('pedidos.excluir');
    Route::get('/pedidos/visualizar/{id}', [PedidoController::class, 'visualizar'])->name('pedidos.visualizar');
    Route::post('/pedidos/insert', [PedidoController::class, 'insert'])->name('pedidos.insert');
    Route::post('/pedidos/update', [PedidoController::class, 'update'])->name('pedidos.update');
    Route::post('/pedidos/delete', [PedidoController::class, 'delete'])->name('pedidos.delete');
    Route::post('/pedidos/setar_pagamento', [PedidoController::class, 'setar_pagamento'])->name('pedidos.setar_pagamento');
    Route::post('/pedidos/setar_entrega', [PedidoController::class, 'setar_entrega'])->name('pedidos.setar_entrega');
    Route::post('/pedidos/setar_recolher', [PedidoController::class, 'setar_recolher'])->name('pedidos.setar_recolher');
    Route::get('/pedidos/adicionar_cliente', [PedidoController::class, 'adicionar_cliente'])->name('pedidos.adicionar_cliente');

    Route::get('/entregas', [EntregaController::class, 'index'])->name('entregas');
    Route::get('/entregas/listar_entregas', [EntregaController::class, 'listar_entregas'])->name('entregas.listar_entregas');

    Route::get('/recolher', [RecolherController::class, 'index'])->name('recolher');
    Route::get('/recolher/listar_recolher', [RecolherController::class, 'listar_recolher'])->name('recolher.listar_recolher');

    Route::get('/pagamentos', [PagamentoController::class, 'index'])->name('pagamentos');

    Route::get('/lavagens', [LavagemController::class, 'index'])->name('lavagens');
    Route::get('/lavagens/adicionar', [LavagemController::class, 'adicionar'])->name('lavagens.adicionar');
    Route::get('/lavagens/editar/{id}', [LavagemController::class, 'editar'])->name('lavagens.editar');
    Route::get('/lavagens/excluir/{id}', [LavagemController::class, 'excluir'])->name('lavagens.excluir');
    Route::get('/lavagens/visualizar/{id}', [LavagemController::class, 'visualizar'])->name('lavagens.visualizar');
    Route::post('/lavagens/insert', [LavagemController::class, 'insert'])->name('lavagens.insert');
    Route::post('/lavagens/update', [LavagemController::class, 'update'])->name('lavagens.update');
    Route::post('/lavagens/delete', [LavagemController::class, 'delete'])->name('lavagens.delete');

    Route::get('/relatorios/pedidos', [RelatorioController::class, 'pedidos'])->name('relatorios.pedidos');
    Route::get('/relatorios/lavagens', [RelatorioController::class, 'lavagens'])->name('relatorios.lavagens');
    Route::get('/relatorios/contas_pagar', [RelatorioController::class, 'contas_pagar'])->name('relatorios.contas_pagar');
    Route::post('/relatorios/pedidos/gerar', [RelatorioController::class, 'pedidos_gerar'])->name('relatorios.pedidos.gerar');
    Route::post('/relatorios/lavagens/gerar', [RelatorioController::class, 'lavagens_gerar'])->name('relatorios.lavagens.gerar');
    Route::post('/relatorios/contas_pagar/gerar', [RelatorioController::class, 'contas_pagar_gerar'])->name('relatorios.contas_pagar.gerar');

    Route::post('/imprimir', [ImprimirController::class, 'imprimir'])->name('imprimir');

    Route::get('/entregadores', [EntregadorController::class, 'index'])->name('entregadores');
    Route::get('/entregadores/adicionar', [EntregadorController::class, 'adicionar'])->name('entregadores.adicionar');
    Route::get('/entregadores/editar/{id}', [EntregadorController::class, 'editar'])->name('entregadores.editar');
    Route::get('/entregadores/excluir/{id}', [EntregadorController::class, 'excluir'])->name('entregadores.excluir');
    Route::post('/entregadores/insert', [EntregadorController::class, 'insert'])->name('entregadores.insert');
    Route::post('/entregadores/update', [EntregadorController::class, 'update'])->name('entregadores.update');
    Route::post('/entregadores/delete', [EntregadorController::class, 'delete'])->name('entregadores.delete');

    Route::get('/contas_pagar', [ContaPagarController::class, 'index'])->name('contas_pagar');
    Route::get('/contas_pagar/adicionar', [ContaPagarController::class, 'adicionar'])->name('contas_pagar.adicionar');
    Route::get('/contas_pagar/editar/{id}', [ContaPagarController::class, 'editar'])->name('contas_pagar.editar');
    Route::get('/contas_pagar/excluir/{id}', [ContaPagarController::class, 'excluir'])->name('contas_pagar.excluir');
    Route::get('/contas_pagar/visualizar/{id}', [ContaPagarController::class, 'visualizar'])->name('contas_pagar.visualizar');
    Route::post('/contas_pagar/insert', [ContaPagarController::class, 'insert'])->name('contas_pagar.insert');
    Route::post('/contas_pagar/update', [ContaPagarController::class, 'update'])->name('contas_pagar.update');
    Route::post('/contas_pagar/delete', [ContaPagarController::class, 'delete'])->name('contas_pagar.delete');
});
