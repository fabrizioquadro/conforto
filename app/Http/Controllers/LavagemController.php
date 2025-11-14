<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lavagem;
use App\Models\LavagemProduto;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Support\Facades\DB;

class LavagemController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_lavagens');

        if($_GET && $_GET['all'] == 'true'){
            $lavagens = Lavagem::all();
        }
        else{
            $lavagens = Lavagem::where('st_lavagem',"<>",'Finalizado')
            ->orWhere('st_pagamento','Não')
            ->get();
        }

        return view('lavagens/index', compact('lavagens'));
    }

    public function adicionar(){
        //setar o menu
        session()->put('menu_active','menu_lavagens');

        $clientes = Cliente::all()->sortBy('nome');
        $produtos = Produto::all()->sortBy('nome');
        return view('lavagens/adicionar', compact('clientes','produtos'));
    }

    public function insert(Request $request){
        DB::beginTransaction();

        try {
            $dados = [
                'cliente_id' => $request->cliente_id,
                'dt_lavagem' => $request->dt_lavagem,
                'dt_pagamento' => $request->dt_pagamento,
                'vl_lavagem' => valorFormDb($request->vl_lavagem),
                'obs' => $request->obs,
                'st_lavagem' => $request->st_lavagem,
                'st_pagamento' => $request->st_pagamento,
                'vl_desconto' => valorFormDb($request->vl_desconto),
                'vl_adicional' => valorFormDb($request->vl_adicional),
                'vl_pagamento' => valorFormDb($request->vl_pagamento),
                'forma_pagamento' => $request->forma_pagamento,
            ];

            $lavagem = Lavagem::create($dados);

            //vamos adicionar os produtos a esta lavagem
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
                        'lavagem_id' => $lavagem->id,
                        'produto_id' => $produto_id,
                        'dt_lavagem' => $lavagem->dt_lavagem,
                        'quantidade' => $quantidade,
                        'vl_unit' => $vl_unit,
                        'vl_total' => $vl_total,
                    ];
                    LavagemProduto::create($dados);
                }
            }

            DB::commit();
            return redirect()->route('lavagens')->with('mensagem', 'Lavagem Cadastrada');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('lavagens')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function editar($id){
        //setar o menu
        session()->put('menu_active','menu_lavagens');

        $clientes = Cliente::all()->sortBy('nome');
        $produtos = Produto::all()->sortBy('nome');
        $lavagem = Lavagem::where('id', $id)->first();
        return view('lavagens/editar', compact('clientes','produtos','lavagem'));
    }

    public function update(Request $request){
        DB::beginTransaction();

        try {
            $dados = [
                'cliente_id' => $request->cliente_id,
                'dt_lavagem' => $request->dt_lavagem,
                'dt_pagamento' => $request->dt_pagamento,
                'vl_lavagem' => valorFormDb($request->vl_lavagem),
                'obs' => $request->obs,
                'st_lavagem' => $request->st_lavagem,
                'st_pagamento' => $request->st_pagamento,
                'vl_desconto' => valorFormDb($request->vl_desconto),
                'vl_adicional' => valorFormDb($request->vl_adicional),
                'vl_pagamento' => valorFormDb($request->vl_pagamento),
                'forma_pagamento' => $request->forma_pagamento,
            ];

            Lavagem::where('id', $request->lavagem_id)->update($dados);
            $lavagem = Lavagem::where('id', $request->lavagem_id)->first();

            //vamos Excluir os produtos excluidos
            if($request->produtos_excluir != ""){
                $produtos = explode('-', substr($request->produtos_excluir,1));
                foreach($produtos as $id){
                    LavagemProduto::where('id', $id)->delete();
                }
            }

            foreach($lavagem->produtos as $prod){
                $var = "produto_id_cad_".$prod->id;
                $produto_id = $request->$var;

                if($produto_id != ""){
                    $var = "quantidade_cad_".$prod->id;
                    $quantidade = $request->$var;

                    $var = "vl_unit_cad_".$prod->id;
                    $vl_unit = valorFormDb($request->$var);

                    $var = "vl_total_cad_".$prod->id;
                    $vl_total = valorFormDb($request->$var);

                    $dados = [
                        'produto_id' => $produto_id,
                        'dt_lavagem' => $lavagem->dt_lavagem,
                        'quantidade' => $quantidade,
                        'vl_unit' => $vl_unit,
                        'vl_total' => $vl_total,
                    ];
                    LavagemProduto::where('id', $prod->id)->update($dados);
                }
            }

            //vamos adicionar os produtos a esta lavagem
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
                        'lavagem_id' => $lavagem->id,
                        'produto_id' => $produto_id,
                        'dt_lavagem' => $lavagem->dt_lavagem,
                        'quantidade' => $quantidade,
                        'vl_unit' => $vl_unit,
                        'vl_total' => $vl_total,
                    ];
                    LavagemProduto::create($dados);
                }
            }

            DB::commit();
            return redirect()->route('lavagens')->with('mensagem', 'Lavagem Editada');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('lavagens')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function excluir($id){
        //setar o menu
        session()->put('menu_active','menu_lavagens');

        $lavagem = Lavagem::where('id', $id)->first();
        return view('lavagens/excluir', compact('lavagem'));
    }

    public function delete(Request $request){
        DB::beginTransaction();

        try {
            $lavagem = Lavagem::where('id', $request->lavagem_id)->first();

            LavagemProduto::where('lavagem_id', $lavagem->id)->delete();
            $lavagem->delete();
            DB::commit();
            return redirect()->route('lavagens')->with('mensagem', 'Lavagem Excluída');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('lavagens')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function visualizar($id){
        //setar o menu
        session()->put('menu_active','menu_lavagens');

        $lavagem = Lavagem::where('id', $id)->first();
        return view('lavagens/visualizar', compact('lavagem'));
    }
}
