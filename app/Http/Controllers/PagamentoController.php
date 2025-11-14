<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class PagamentoController extends Controller
{
    public function index(){
        //setar o menu
        session()->put('menu_active','menu_pagamentos');

        $pedidos = Pedido::where('st_pagamento', 'Não')->get();
        return view('pagamentos/index', compact('pedidos'));
    }


}
