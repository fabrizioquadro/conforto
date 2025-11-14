<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;

class ProdutoController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_produtos');

        $produtos = Produto::all();
        return view('produtos/index', compact('produtos'));
    }

    public function adicionar(){
        //setar o menu
        session()->put('menu_active','menu_produtos');

        return view('produtos/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = $request->except('_token','valor_aluguel','valor_lavagem');
            $dados['valor_aluguel_varejo'] = valorFormDb($request->valor_aluguel_varejo);
            $dados['valor_aluguel_atacado'] = valorFormDb($request->valor_aluguel_atacado);
            $dados['valor_lavagem'] = valorFormDb($request->valor_lavagem);

            Produto::create($dados);

            return redirect()->route('produtos')->with('mensagem', 'Produto Cadastrado');
        } catch (\Exception $e) {
            return redirect()->route('produtos')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function editar($id){
        //setar o menu
        session()->put('menu_active','menu_produtos');

        $produto = Produto::where('id', $id)->first();
        return view('produtos/editar', compact('produto'));
    }

    public function update(Request $request){
        try {
            $dados = $request->except('_token','valor_aluguel','valor_lavagem','produto_id');
            $dados['valor_aluguel_varejo'] = valorFormDb($request->valor_aluguel_varejo);
            $dados['valor_aluguel_atacado'] = valorFormDb($request->valor_aluguel_atacado);
            $dados['valor_lavagem'] = valorFormDb($request->valor_lavagem);

            Produto::where('id', $request->produto_id)->update($dados);

            return redirect()->route('produtos')->with('mensagem', 'Produto Editado');
        } catch (\Exception $e) {
            return redirect()->route('produtos')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function excluir($id){
        //setar o menu
        session()->put('menu_active','menu_produtos');

        $produto = Produto::where('id', $id)->first();
        return view('produtos/excluir', compact('produto'));
    }

    public function delete(Request $request){
        try {
            Produto::where('id', $request->produto_id)->delete();

            return redirect()->route('produtos')->with('mensagem', 'Produto Excluído');
        } catch (\Exception $e) {
            return redirect()->route('produtos')->with('mensagem_erro', $e->getMessage());
        }

    }

}
