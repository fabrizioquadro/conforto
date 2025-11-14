<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entregador;

class EntregadorController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_entregadores');

        $entregadores = Entregador::all();
        return view('entregadores/index', compact('entregadores'));
    }

    public function adicionar(){
        //setar o menu
        session()->put('menu_active','menu_entregadores');

        return view('entregadores/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = $request->except('_token');

            Entregador::create($dados);
            return redirect()->route('entregadores')->with('mensagem', 'Entregador Cadastrado.');
        } catch (\Exception $e) {
            return redirect()->route('entregadores')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function editar($id){
        //setar o menu
        session()->put('menu_active','menu_entregadores');

        $entregador = Entregador::where('id', $id)->first();
        return view('entregadores/editar', compact('entregador'));
    }

    public function update(Request $request){
        try {
            $dados = $request->except('_token','entregador_id');

            Entregador::where('id', $request->entregador_id)->update($dados);
            return redirect()->route('entregadores')->with('mensagem', 'Entregador Editado.');
        } catch (\Exception $e) {
            return redirect()->route('entregadores')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function excluir($id){
        //setar o menu
        session()->put('menu_active','menu_entregadores');

        $entregador = Entregador::where('id', $id)->first();
        return view('entregadores/excluir', compact('entregador'));
    }

    public function delete(Request $request){
        try {
            Entregador::where('id', $request->entregador_id)->delete();
            return redirect()->route('entregadores')->with('mensagem', 'Entregador Excluído.');
        } catch (\Exception $e) {
            return redirect()->route('entregadores')->with('mensagem_erro', $e->getMessage());
        }

    }
}
