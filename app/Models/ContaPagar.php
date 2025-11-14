<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContaPagar extends Model
{
    use HasFactory;

    protected $fillable = [
        'fornecedor',
        'descricao',
        'dt_vencimento',
        'vl_conta',
        'dt_pagamento',
        'vl_pagamento',
        'st_conta',
    ];
}
