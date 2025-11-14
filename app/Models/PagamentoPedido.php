<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagamentoPedido extends Model
{
    use HasFactory;

    protected $fillable = [
        'pagamento_id',
        'pedido_id',
    ];
}
