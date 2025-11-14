@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-cash-minus"></i>
                Visualizar Conta Pagar
            </h4>
        </div>
        <hr>
        <div class="row mt-2 gy-4">
            <div class="col-md-12 form-group">
                <label for="descricao">Descrição:</label><br>
                <b>{{ $conta->descricao }}</b>
            </div>
            <div class="col-md-6 form-group">
                <label for="fornecedor">Fornecedor:</label><br>
                <b>{{ $conta->fornecedor }}</b>
            </div>
            <div class="col-md-3 form-group">
                <label for="dt_vencimento">Vencimento:</label><br>
                <b>{{ dataDbForm($conta->dt_vencimento) }}</b>
            </div>
            <div class="col-md-3 form-group">
                <label for="vl_conta">Valor:</label><br>
                <b>{{ valorDbForm($conta->vl_conta) }}</b>
            </div>
            <div class="col-md-4 form-group">
                <label for="st_conta">Situação:</label><br>
                <b>{{ $conta->st_conta }}</b>
            </div>
            @if($conta->st_conta == "Paga")
                <div class="col-md-4 form-group">
                    <label for="dt_pagamento">Data Pagamento:</label><br>
                    <b>{{ dataDbForm($conta->dt_pagamento) }}</b>
                </div>
                <div class="col-md-4 form-group">
                    <label for="vl_pagamento">Valor Pagamento:</label><br>
                    <b>{{ valorDbForm($conta->vl_pagamento) }}</b>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
