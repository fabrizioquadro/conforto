<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_clientes');

        $clientes = Cliente::all();
        return view('clientes/index', compact('clientes'));
    }

    public function adicionar(){
        //setar o menu
        session()->put('menu_active','menu_clientes');

        return view('clientes/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = $request->except('_token');
            Cliente::create($dados);

            return redirect()->route('clientes')->with('mensagem', 'Cliente Cadastrado');
        } catch (\Exception $e) {
            return redirect()->route('clientes')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function editar($id){
        //setar o menu
        session()->put('menu_active','menu_clientes');

        $cliente = Cliente::where('id', $id)->first();

        return view('clientes/editar', compact('cliente'));
    }

    public function update(Request $request){
        try {
            $dados = $request->except('_token','cliente_id');
            Cliente::where('id', $request->cliente_id)->update($dados);

            return redirect()->route('clientes')->with('mensagem', 'Cliente Editado');
        } catch (\Exception $e) {
            return redirect()->route('clientes')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function excluir($id){
        //setar o menu
        session()->put('menu_active','menu_clientes');

        $cliente = Cliente::where('id', $id)->first();

        return view('clientes/excluir', compact('cliente'));
    }

    public function delete(Request $request){
        try {
            Cliente::where('id', $request->cliente_id)->delete();

            return redirect()->route('clientes')->with('mensagem', 'Cliente Excluído');
        } catch (\Exception $e) {
            return redirect()->route('clientes')->with('mensagem_erro', $e->getMessage());
        }

    }

}
