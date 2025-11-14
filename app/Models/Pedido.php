<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'entregador_id',
        'dt_pedido',
        'dt_entrega',
        'dt_recolher',
        'dt_pagamento',
        'vl_pedido',
        'vl_entrega',
        'ds_entrega',
        'obs',
        'codigo_reserva',
        'st_pedido',
        'st_pagamento',
    ];

    public function cliente(){
        return $this->belongsTo(Cliente::class);
    }

    public function entregador(){
        return $this->belongsTo(Entregador::class);
    }

    public function produtos(){
        return $this->hasMany(PedidoProduto::class);
    }

    public function pagamento(){
        $linha = PagamentoPedido::where('pedido_id', $this->id)->first();
        if($linha){
            return Pagamento::where('id', $linha->pagamento_id)->first();
        }
        return false;
    }

    public static function get_relatorio($dados){
        $where = array();
        if($dados['cliente_id'] != ""){
            $where[] = ['cliente_id','=',$dados['cliente_id']];
        }
        if($dados['entregador_id'] != ""){
            $where[] = ['entregador_id','=',$dados['entregador_id']];
        }
        if($dados['st_pedido'] != ""){
            $where[] = ['st_pedido','=',$dados['st_pedido']];
        }
        if($dados['st_pagamento'] != ""){
            $where[] = ['st_pagamento','=',$dados['st_pagamento']];
        }
        if($dados['dt_inc_entrega'] != ""){
            $where[] = ['dt_entrega','>=',$dados['dt_inc_entrega']];
        }
        if($dados['dt_fn_entrega'] != ""){
            $where[] = ['dt_entrega','<=',$dados['dt_fn_entrega']];
        }
        if($dados['dt_inc_recolher'] != ""){
            $where[] = ['dt_recolher','>=',$dados['dt_inc_recolher']];
        }
        if($dados['dt_fn_recolher'] != ""){
            $where[] = ['dt_recolher','<=',$dados['dt_fn_recolher']];
        }
        if($dados['dt_inc_pagamento'] != ""){
            $where[] = ['dt_pagamento','>=',$dados['dt_inc_pagamento']];
        }
        if($dados['dt_fn_pagamento'] != ""){
            $where[] = ['dt_pagamento','<=',$dados['dt_fn_pagamento']];
        }

        return SELF::where($where)->orderBy('dt_pedido')->get();
    }
}
