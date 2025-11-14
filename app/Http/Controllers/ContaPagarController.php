<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContaPagar;

class ContaPagarController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_contas_pagar');
        $contas = ContaPagar::all();

        return view('contas_pagar/index', compact('contas'));
    }

    public function adicionar(){
        //setar o menu
        session()->put('menu_active','menu_contas_pagar');

        return view('contas_pagar/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = [
                'fornecedor' => $request->fornecedor,
                'descricao' => $request->descricao,
                'dt_vencimento' => $request->dt_vencimento,
                'vl_conta' => valorFormDb($request->vl_conta),
                'dt_pagamento' => $request->dt_pagamento,
                'vl_pagamento' => valorFormDb($request->vl_pagamento),
                'st_conta' => $request->st_conta,
            ];

            ContaPagar::create($dados);

            return redirect()->route('contas_pagar')->with('mensagem', 'Conta Pagar Cadastrada');
        } catch (\Exception $e) {
            return redirect()->route('contas_pagar')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function editar($id){
        //setar o menu
        session()->put('menu_active','menu_contas_pagar');

        $conta = ContaPagar::where('id', $id)->first();
        return view('contas_pagar/editar', compact('conta'));
    }

    public function update(Request $request){
        try {
            $dados = [
                'fornecedor' => $request->fornecedor,
                'descricao' => $request->descricao,
                'dt_vencimento' => $request->dt_vencimento,
                'vl_conta' => valorFormDb($request->vl_conta),
                'dt_pagamento' => $request->dt_pagamento,
                'vl_pagamento' => valorFormDb($request->vl_pagamento),
                'st_conta' => $request->st_conta,
            ];

            ContaPagar::where('id', $request->conta_pagar_id)->update($dados);

            return redirect()->route('contas_pagar')->with('mensagem', 'Conta Pagar Editada');
        } catch (\Exception $e) {
            return redirect()->route('contas_pagar')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function excluir($id){
        //setar o menu
        session()->put('menu_active','menu_contas_pagar');

        $conta = ContaPagar::where('id', $id)->first();
        return view('contas_pagar/excluir', compact('conta'));
    }

    public function delete(Request $request){
        try {
            ContaPagar::where('id', $request->conta_pagar_id)->delete();

            return redirect()->route('contas_pagar')->with('mensagem', 'Conta Pagar Excluída');
        } catch (\Exception $e) {
            return redirect()->route('contas_pagar')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function visualizar($id){
        //setar o menu
        session()->put('menu_active','menu_contas_pagar');

        $conta = ContaPagar::where('id', $id)->first();
        return view('contas_pagar/visualizar', compact('conta'));
    }
}
