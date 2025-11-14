<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoProduto;
use App\Models\Cliente;
use App\Models\Produto;
use App\Models\Pagamento;
use App\Models\PagamentoPedido;
use App\Models\Entregador;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_pedidos');

        $pedidos = Pedido::whereIn('st_pedido',['Agendado','Entregue','Orçamento'])->get();
        return view('pedidos/index', compact('pedidos'));
    }

    public function adicionar(){
        //setar o menu
        session()->put('menu_active','menu_pedidos');

        $clientes = Cliente::all()->sortBy('nome');
        $produtos = Produto::all()->sortBy('nome');
        $entregadores = Entregador::all()->sortBy('nome');
        return view('pedidos/adicionar', compact('clientes','produtos','entregadores'));
    }

    public function adicionar_cliente(){
        $dados = [
            'nome' => $_GET['nome'],
            'cpf' => $_GET['cpf'],
            'email' => $_GET['email'],
            'telefone' => $_GET['telefone'],
            'endereco' => $_GET['endereco'],
        ];
        $cliente = Cliente::create($dados);

        $clientes = Cliente::all()->sortBy('nome');

        $html = "
        <select class='form-select combobox' id='cliente_id' name='cliente_id'>
            <option value=''>Opções</option>
        ";
        foreach($clientes as $linha){
            if($linha->id == $cliente->id){
                $selected = 'selected';
            }
            else{
                $selected = '';
            }
            $html .= "<option data-endereco='$linha->endereco' value='$linha->id' $selected>$linha->nome</option>";
        }
        $html .= "
            </select>
            <label for='cliente_id'>Cliente:</label>
        ";

        $retorno['html'] = $html;
        $retorno['endereco'] = $cliente->endereco;
        echo json_encode($retorno);
    }

    public function insert(Request $request){
        DB::beginTransaction();

        try {
            $dados = [
                'cliente_id' => $request->cliente_id,
                'entregador_id' => $request->entregador_id,
                'dt_pedido' => date('Y-m-d'),
                'dt_entrega' => $request->dt_entrega,
                'dt_recolher' => $request->dt_recolher,
                'dt_pagamento' => $request->dt_pagamento,
                'vl_pedido' => valorFormDb($request->vl_pedido),
                'vl_entrega' => valorFormDb($request->vl_entrega),
                'ds_entrega' => $request->ds_entrega,
                'obs' => $request->obs,
                'codigo_reserva' => $request->codigo_reserva,
                'st_pedido' => $request->st_pedido,
                'st_pagamento' => $request->st_pagamento,
            ];

            $pedido = Pedido::create($dados);

            $st_produto_orcamento = "Não";
            if($pedido->st_pedido == "Orçamento"){
                $st_produto_orcamento = "Sim";
            }

            //vamos adicionar os produtos a este pedido
            for($i=0 ; $i<=$request->contador_produtos ; $i++){
                $var = "produto_id_".$i;
                $produto_id = $request->$var;

                if($produto_id != ""){
                    $var = "quantidade_".$i;
                    $quantidade = $request->$var;

                    $var = "vl_unit_".$i;
                    $vl_unit = valorFormDb($request->$var);

                    $var = "vl_total_".$i;
                    $vl_total = valorFormDb($request->$var);

                    $dados = [
                        'pedido_id' => $pedido->id,
                        'produto_id' => $produto_id,
                        'dt_entrega' => $pedido->dt_entrega,
                        'dt_recolher' => $pedido->dt_recolher,
                        'quantidade' => $quantidade,
                        'vl_unit' => $vl_unit,
                        'vl_total' => $vl_total,
                        'st_orcamento' => $st_produto_orcamento,
                    ];
                    PedidoProduto::create($dados);
                }
            }

            //vamos analizar se vamos cadastrar o pgt
            if($pedido->st_pagamento == "Sim"){
                $dados = [
                    'cliente_id' => $pedido->cliente_id,
                    'dt_pagamento' => $pedido->dt_pagamento,
                    'vl_total' => $pedido->vl_pedido,
                    'vl_desconto' => valorFormDb($request->vl_desconto),
                    'vl_adicional' => valorFormDb($request->vl_adicional),
                    'vl_pagamento' => valorFormDb($request->vl_pagamento),
                    'forma_pagamento' => $request->forma_pagamento,
                    'obs' => $request->obs_pagamento,
                ];

                $pagamento = Pagamento::create($dados);

                $dados = [
                    'pagamento_id' => $pagamento->id,
                    'pedido_id' => $pedido->id,
                ];

                PagamentoPedido::create($dados);
            }

            DB::commit();
            return redirect()->route('pedidos')->with('mensagem', 'Pedido Cadastrado');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pedidos')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function editar($id){
        //setar o menu
        session()->put('menu_active','menu_pedidos');

        $clientes = Cliente::all()->sortBy('nome');
        $produtos = Produto::all()->sortBy('nome');
        $entregadores = Entregador::all()->sortBy('nome');
        $pedido = Pedido::where('id', $id)->first();
        return view('pedidos/editar', compact('clientes','produtos','pedido','entregadores'));
    }

    public function update(Request $request){
        DB::beginTransaction();

        try {
            $dados = [
                'cliente_id' => $request->cliente_id,
                'entregador_id' => $request->entregador_id,
                'dt_entrega' => $request->dt_entrega,
                'dt_recolher' => $request->dt_recolher,
                'dt_pagamento' => $request->dt_pagamento,
                'vl_pedido' => valorFormDb($request->vl_pedido),
                'vl_entrega' => valorFormDb($request->vl_entrega),
                'ds_entrega' => $request->ds_entrega,
                'obs' => $request->obs,
                'codigo_reserva' => $request->codigo_reserva,
                'st_pedido' => $request->st_pedido,
                'st_pagamento' => $request->st_pagamento,
            ];

            Pedido::where('id', $request->pedido_id)->update($dados);
            $pedido = Pedido::where('id', $request->pedido_id)->first();

            $st_produto_orcamento = "Não";
            if($pedido->st_pedido == "Orçamento"){
                $st_produto_orcamento = "Sim";
            }

            //vamos excluir os produtos que foram excluidos
            if($request->array_produtos_excluir != ""){
                $pedidos_excluir = explode('-', substr($request->array_produtos_excluir,1));
                foreach($pedidos_excluir as $pedido_id){
                    PedidoProduto::where('id', $pedido_id)->delete();
                }
            }

            //vamos analizar os pedidos cadastrados se temos edições ou não
            foreach($pedido->produtos as $prod){
                $var = "produto_id_cad_".$prod->id;
                $produto_id = $request->$var;

                $var = "quantidade_cad_".$prod->id;
                $quantidade = $request->$var;

                $var = "vl_unit_cad_".$prod->id;
                $vl_unit = $request->$var;

                $var = "vl_total_cad_".$prod->id;
                $vl_total = $request->$var;

                $dados = [
                    'produto_id' => $produto_id,
                    'dt_entrega' => $pedido->dt_entrega,
                    'dt_recolher' => $pedido->dt_recolher,
                    'quantidade' => $quantidade,
                    'vl_unit' => valorFormDb($vl_unit),
                    'vl_total' => valorFormDb($vl_total),
                    'st_orcamento' => $st_produto_orcamento,
                ];
                PedidoProduto::where('id', $prod->id)->update($dados);
            }

            //vamos adicionar os produtos a este pedido
            for($i=0 ; $i<=$request->contador_produtos ; $i++){
                $var = "produto_id_".$i;
                $produto_id = $request->$var;

                if($produto_id != ""){
                    $var = "quantidade_".$i;
                    $quantidade = $request->$var;

                    $var = "vl_unit_".$i;
                    $vl_unit = valorFormDb($request->$var);

                    $var = "vl_total_".$i;
                    $vl_total = valorFormDb($request->$var);

                    $dados = [
                        'pedido_id' => $pedido->id,
                        'produto_id' => $produto_id,
                        'dt_entrega' => $pedido->dt_entrega,
                        'dt_recolher' => $pedido->dt_recolher,
                        'quantidade' => $quantidade,
                        'vl_unit' => $vl_unit,
                        'vl_total' => $vl_total,
                        'st_orcamento' => $st_produto_orcamento,
                    ];
                    PedidoProduto::create($dados);
                }
            }

            //vamos analizar se vamos cadastrar o pgt
            if($pedido->st_pagamento == "Sim"){
                $dados = [
                    'cliente_id' => $pedido->cliente_id,
                    'dt_pagamento' => $pedido->dt_pagamento,
                    'vl_total' => $pedido->vl_pedido,
                    'vl_desconto' => valorFormDb($request->vl_desconto),
                    'vl_adicional' => valorFormDb($request->vl_adicional),
                    'vl_pagamento' => valorFormDb($request->vl_pagamento),
                    'forma_pagamento' => $request->forma_pagamento,
                    'obs' => $request->obs_pagamento,
                ];

                //vamos analizar se há pagamento para este pedido
                if($pedido->pagamento()){
                    $pedido->pagamento()->update($dados);
                }
                else{
                    $pagamento = Pagamento::create($dados);

                    $dados = [
                        'pagamento_id' => $pagamento->id,
                        'pedido_id' => $pedido->id,
                    ];

                    PagamentoPedido::create($dados);
                }
            }

            DB::commit();
            return redirect()->route('pedidos')->with('mensagem', 'Pedido Editado');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pedidos')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function excluir($id){
        //setar o menu
        session()->put('menu_active','menu_pedidos');

        $pedido = Pedido::where('id', $id)->first();
        return view('pedidos/excluir', compact('pedido'));
    }

    public function delete(Request $request){
        DB::beginTransaction();

        try {
            $pedido = Pedido::where('id', $request->pedido_id)->first();

            //vamos excluir os produtos do pedido
            PedidoProduto::where('pedido_id', $pedido->id)->delete();
            $pagamento = false;

            if($pedido->pagamento()){
                $pagamento = $pedido->pagamento();
            }
            PagamentoPedido::where('pedido_id', $pedido->id)->delete();
            if($pagamento){
                $pagamento->delete();
            }

            $pedido->delete();

            DB::commit();
            return redirect()->route('pedidos')->with('mensagem', 'Pedido Excluído');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pedidos')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function visualizar($id){
        //setar o menu
        session()->put('menu_active','menu_pedidos');

        $pedido = Pedido::where('id', $id)->first();
        return view('pedidos/visualizar', compact('pedido'));
    }

    public function setar_pagamento(Request $request){
        DB::beginTransaction();

        try {
            $pedido = Pedido::where('id', $request->pedido_id)->first();
            $pedido->dt_pagamento = $request->dt_pagamento;
            $pedido->st_pagamento = 'Sim';
            $pedido->save();

            $dados = [
                'cliente_id' => $pedido->cliente_id,
                'dt_pagamento' => $pedido->dt_pagamento,
                'vl_total' => $pedido->vl_pedido,
                'vl_desconto' => valorFormDb($request->vl_desconto),
                'vl_adicional' => valorFormDb($request->vl_adicional),
                'vl_pagamento' => valorFormDb($request->vl_pagamento),
                'forma_pagamento' => $request->forma_pagamento,
                'obs' => $request->obs_pagamento,
            ];

            $pagamento = Pagamento::create($dados);

            $dados = [
                'pagamento_id' => $pagamento->id,
                'pedido_id' => $pedido->id,
            ];

            PagamentoPedido::create($dados);


            DB::commit();
            return redirect()->route('pedidos.visualizar', $pedido->id)->with('mensagem', 'Pagamento Setado');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pedidos')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function setar_entrega(Request $request){
        DB::beginTransaction();

        try {
            $pedido = Pedido::where('id', $request->pedido_id)->first();
            $pedido->dt_entrega = $request->dt_entrega;
            $pedido->dt_recolher = $request->dt_recolher;
            $pedido->st_pedido = 'Entregue';
            $pedido->save();

            DB::commit();
            return redirect()->route('pedidos.visualizar', $pedido->id)->with('mensagem', 'Pedido Entregue');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pedidos')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function setar_recolher(Request $request){
        DB::beginTransaction();

        try {
            $pedido = Pedido::where('id', $request->pedido_id)->first();
            $pedido->dt_recolher = $request->dt_recolher;
            $pedido->st_pedido = 'Finalizado';
            $pedido->save();

            DB::commit();
            return redirect()->route('pedidos.visualizar', $pedido->id)->with('mensagem', 'Pedido Entregue');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pedidos')->with('mensagem_erro', $e->getMessage());
        }
    }

}
