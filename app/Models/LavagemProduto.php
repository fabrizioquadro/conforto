<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LavagemProduto extends Model
{
    use HasFactory;

    protected $fillable = [
        'lavagem_id',
        'produto_id',
        'dt_lavagem',
        'quantidade',
        'vl_unit',
        'vl_total',
    ];

    public function produto(){
        return $this->belongsTo(Produto::class);
    }
}
