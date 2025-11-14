<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'estoque',
        'estoque_minimo',
        'valor_aluguel_varejo',
        'valor_aluguel_atacado',
        'valor_lavagem',
    ];

    public function get_estoque_data($data){
        //vamos descobrir quantos estarão utilizados nessa data
        $estoque_utilizado = PedidoProduto::where('produto_id', $this->id)
        ->where('dt_entrega','<=',$data)
        ->where('dt_recolher','>',$data)
        ->where('st_orcamento','Não')
        ->sum('quantidade');

        return $this->estoque - $estoque_utilizado;
    }
}
