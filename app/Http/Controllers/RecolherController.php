<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class RecolherController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_recolher');

        return view('recolher/index');
    }

    public function listar_recolher(){
        $eventos = [];

        //vamos buscar todas as datas que possuem entregas como agendadas
        $pedidos = Pedido::where('st_pedido', 'Entregue')->get();

        foreach($pedidos as $pedido){
            $cor = "#FFFF00";

            $eventos[] = [
                'id' => "$pedido->id",
                'title' => $pedido->cliente->nome,
                'start' => $pedido->dt_recolher." 08:00:00",
                'end' => $pedido->dt_recolher." 08:00:00",
                'color' => $cor
            ];
        }

        echo json_encode($eventos);
    }
}
