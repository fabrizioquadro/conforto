<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'dt_pagamento',
        'vl_total',
        'vl_desconto',
        'vl_adicional',
        'vl_pagamento',
        'forma_pagamento',
        'obs',
    ];
}
