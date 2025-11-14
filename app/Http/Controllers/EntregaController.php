<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class EntregaController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_entregas');

        return view('entregas/index');
    }

    public function listar_entregas(){
        $eventos = [];
        $data = date('Y-m-d');

        //vamos buscar todas as datas que possuem entregas como agendadas
        $datas = Pedido::select('dt_entrega')
        ->where('st_pedido','Agendado')
        ->orderby('dt_entrega')
        ->distinct()->get();

        foreach($datas as $linha){
            $data = $linha->dt_entrega;
            //vamos buscar os pedidos para esta data
            $pedidos = Pedido::where('st_pedido','Agendado')
            ->where('dt_entrega', $data)
            ->get();

            foreach($pedidos as $pedido){
                //vamos verificar se o pedido vai com a cor vermelha ou verde
                $cor = "#00FF00";
                foreach($pedido->produtos as $prod){
                    if($prod->produto->get_estoque_data($data) < 0){
                        $cor = "#ec5353";
                    }
                }
                $eventos[] = [
                    'id' => "$pedido->id",
                    'title' => $pedido->cliente->nome,
                    'start' => $pedido->dt_entrega." 08:00:00",
                    'end' => $pedido->dt_entrega." 08:00:00",
                    'color' => $cor
                ];
            }
        }

        echo json_encode($eventos);
    }
}
