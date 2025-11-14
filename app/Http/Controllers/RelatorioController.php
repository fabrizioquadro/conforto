<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Lavagem;
use App\Models\Entregador;
use App\Models\ContaPagar;

class RelatorioController extends Controller
{
    public function pedidos(){
        //setar o menu
        session()->put('menu_active','menu_rel_pedidos');

        $clientes = Cliente::all()->sortBy('nome');
        $entregadores = Entregador::all()->sortBy('nome');

        return view('relatorios/pedidos/index', compact('clientes','entregadores'));
    }

    public function pedidos_gerar(Request $request){
        //setar o menu
        session()->put('menu_active','menu_rel_pedidos');

        $filtros = $request->all();
        $cliente_nome = null;
        $entregador_nome = null;
        if($filtros['cliente_id']){
            $cliente = Cliente::where('id', $filtros['cliente_id'])->first();
            $cliente_nome = $cliente->nome;
        }
        if($filtros['entregador_id']){
            $entregador = Entregador::where('id', $filtros['entregador_id'])->first();
            $entregador_nome = $entregador->nome;
        }
        $pedidos = Pedido::get_relatorio($filtros);
        $contador_pedido = 0;
        $contador_pagamento = 0;
        $contador_entrega = 0;

        return view('relatorios/pedidos/gerar', compact('filtros','pedidos','cliente_nome','contador_pedido','contador_pagamento','entregador_nome','contador_entrega'));
    }

    public function lavagens(){
        //setar o menu
        session()->put('menu_active','menu_rel_lavagens');

        $clientes = Cliente::all()->sortBy('nome');

        return view('relatorios/lavagens/index', compact('clientes'));
    }

    public function lavagens_gerar(Request $request){
        //setar o menu
        session()->put('menu_active','menu_rel_lavagens');

        $filtros = $request->all();
        $cliente_nome = null;
        if($filtros['cliente_id']){
            $cliente = Cliente::where('id', $filtros['cliente_id'])->first();
            $cliente_nome = $cliente->nome;
        }
        $lavagens = Lavagem::get_relatorio($filtros);
        $contador_lavagem = 0;
        $contador_pagamento = 0;

        return view('relatorios/lavagens/gerar', compact('filtros','lavagens','cliente_nome','contador_lavagem','contador_pagamento'));
    }

    public function contas_pagar(){
        //setar o menu
        session()->put('menu_active','menu_rel_contas_pagar');

        $fornecedores = ContaPagar::select('fornecedor')->distinct()->get();

        return view('relatorios/contas_pagar/index', compact('fornecedores'));
    }

    public function contas_pagar_gerar(Request $request){
        //setar o menu
        session()->put('menu_active','menu_rel_contas_pagar');

        $dados = $request->all();

        $where = array();
        if($dados['fornecedor'] != ""){
            $where[] = ['fornecedor','=',$dados['fornecedor']];
        }
        if($dados['st_conta'] != ""){
            $where[] = ['st_conta','=',$dados['st_conta']];
        }
        if($dados['dt_inc_vencimento'] != ""){
            $where[] = ['dt_vencimento','>=',$dados['dt_inc_vencimento']];
        }
        if($dados['dt_fn_vencimento'] != ""){
            $where[] = ['dt_vencimento','<=',$dados['dt_fn_vencimento']];
        }
        if($dados['dt_inc_pagamento'] != ""){
            $where[] = ['dt_pagamento','>=',$dados['dt_inc_pagamento']];
        }
        if($dados['dt_fn_pagamento'] != ""){
            $where[] = ['dt_pagamento','<=',$dados['dt_fn_pagamento']];
        }

        $contas = ContaPagar::where($where)->orderBy('dt_vencimento')->get();

        $contador_conta = 0;
        $contador_pagamento = 0;

        return view('relatorios/contas_pagar/gerar', compact('dados','contas','contador_conta','contador_pagamento'));
    }

}
