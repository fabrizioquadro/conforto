<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Pedido;
use App\Models\Lavagem;
use App\Models\ContaPagar;

class DashboardController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_dashboard');

        //vamos trazer as entregas para hoje
        $data = date('Y-m-d');
        $entregas = Pedido::where('dt_entrega', $data)
        ->where('st_pedido', 'Agendado')
        ->get();

        $buscas = Pedido::where('dt_recolher', $data)
        ->where('st_pedido', 'Entregue')
        ->get();

        $pagamentos_pedidos = Pedido::where('dt_pagamento', '<=', $data)
        ->where('st_pagamento', 'Não')
        ->get();

        $pagamentos_lavagens = Lavagem::where('dt_pagamento', '<=', $data)
        ->where('st_pagamento', 'Não')
        ->get();

        $contas = ContaPagar::where('dt_vencimento', '<=', $data)
        ->where('st_conta', 'Aberta')
        ->orderBy('dt_vencimento')
        ->get();

        return view('dashboard/index', compact('entregas','buscas','pagamentos_pedidos','pagamentos_lavagens','contas'));
    }

    public function perfil(){
        //setar o menu
        session()->put('menu_active','menu_dashboard');

        $user = auth()->user();
        return view('dashboard/perfil', compact('user'));
    }

    public function atualizar_foto(Request $request){
        try {
            $user = auth()->user();
            if($request->hasFile('imagem') && $request->file('imagem')->isValid()){
                $imagem = $request->imagem;
                $extensao = $imagem->extension();

                $nm_imagem = $user->id.".".$extensao;
                $request->imagem->move(public_path('img/usuarios'), $nm_imagem);

                $user->imagem = $nm_imagem;
                $user->save();
            }
            return redirect()->route('perfil')->with('mensagem', 'Foto Atualizado!');
        } catch (\Exception $e) {
            return redirect()->route('perfil')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function update(Request $request){
        try {
            $user = auth()->user();
            $user->nome = $request->nome;
            $user->email = $request->email;
            $user->save();
            return redirect()->route('perfil')->with('mensagem', 'Perfil Atualizado!');
        } catch (\Exception $e) {
            return redirect()->route('perfil')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function alterar_senha(Request $request){
        try {
            $user = auth()->user();
            if(Hash::check($request->password, $user->password)){
                if($request->novo_password == $request->confirma_password){
                    $user->password = bcrypt($request->novo_password);
                    $user->save();
                    return redirect()->route('perfil')->with('mensagem', 'Senha Alterada!');
                }
                else{
                    return redirect()->back()->with('mensagem_erro', "Nova Senha e Confirmar Senha não são iguais");
                }
            }
            else{
                return redirect()->back()->with('mensagem_erro', "Senha Inválido");
            }
        } catch (\Exception $e) {
            return redirect()->route('perfil')->with('mensagem_erro', $e->getMessage());
        }
    }

}
