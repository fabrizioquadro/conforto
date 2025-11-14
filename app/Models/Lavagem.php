<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lavagem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'dt_lavagem',
        'dt_pagamento',
        'vl_lavagem',
        'obs',
        'st_lavagem',
        'st_pagamento',
        'vl_desconto',
        'vl_adicional',
        'vl_pagamento',
        'forma_pagamento',
    ];

    public function cliente(){
        return $this->belongsTo(Cliente::class);
    }

    public function produtos(){
        return $this->hasMany(LavagemProduto::class);
    }

    public static function get_relatorio($dados){
        $where = array();
        if($dados['cliente_id'] != ""){
            $where[] = ['cliente_id','=',$dados['cliente_id']];
        }
        if($dados['st_lavagem'] != ""){
            $where[] = ['st_lavagem','=',$dados['st_lavagem']];
        }
        if($dados['st_pagamento'] != ""){
            $where[] = ['st_pagamento','=',$dados['st_pagamento']];
        }
        if($dados['dt_inc_lavagem'] != ""){
            $where[] = ['dt_lavagem','>=',$dados['dt_inc_lavagem']];
        }
        if($dados['dt_fn_lavagem'] != ""){
            $where[] = ['dt_lavagem','<=',$dados['dt_fn_lavagem']];
        }
        if($dados['dt_inc_pagamento'] != ""){
            $where[] = ['dt_pagamento','>=',$dados['dt_inc_pagamento']];
        }
        if($dados['dt_fn_pagamento'] != ""){
            $where[] = ['dt_pagamento','<=',$dados['dt_fn_pagamento']];
        }

        return SELF::where($where)->orderBy('dt_lavagem')->get();
    }
}
