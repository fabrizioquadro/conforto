@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-washing-machine"></i>
                Relatórios Lavagens - Gerar
            </h4>
            <button type="button" id="botao_imprimir" class="btn btn-sm btn-primary">Imprimir</button>
        </div>
        @if($mensagem = Session::get('mensagem'))
            <div class="alert alert-success alert-dismissible mt-3" role="alert">
                {{ $mensagem }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if($mensagem = Session::get('mensagem_erro'))
            <div class="alert alert-danger alert-dismissible mt-3" role="alert">
                {{ $mensagem }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <hr>
        <div id="div_dados">
            <div class="row mt-3 gy-4">
                <div class="col-md-6 form-group">
                    <label for="cliente_id">Cliente:</label><br>
                    <b>{{ $cliente_nome }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="st_pedido">Situação Pedido:</label><br>
                    <b>{{ $filtros['st_lavagem'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="st_pagamento">Situação Pagamento:</label><br>
                    <b>{{ $filtros['st_pagamento'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_inc_lavagem">Lavagem Início:</label><br>
                    <b>{{ $filtros['dt_inc_lavagem'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_fn_entrega">Lavagem Final:</label><br>
                    <b>{{ $filtros['dt_fn_lavagem'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_inc_pagamento">Pagamento Início:</label><br>
                    <b>{{ $filtros['dt_inc_pagamento'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_fn_pagamento">Pagamento Final:</label><br>
                    <b>{{ $filtros['dt_fn_pagamento'] }}</b>
                </div>
            </div>
            <hr>
            <h5 class="card-title">Lavagens</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Data Lavagem</th>
                            <th>Cliente</th>
                            <th>Situação</th>
                            <th>Pagamento</th>
                            <th>Data Pagamento</th>
                            <th>Valor Lavagem</th>
                            <th>Valor Pagamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lavagens as $lavagem)
                            @php
                            $vl_pagamento = $lavagem->st_pagamento == 'Sim' ? $lavagem->vl_pagamento : '0.00';
                            $contador_pagamento += $vl_pagamento;
                            $contador_lavagem += $lavagem->vl_lavagem;
                            @endphp
                            <tr>
                                <td>{{ dataDbForm($lavagem->dt_lavagem) }}</td>
                                <td>{{ $lavagem->cliente->nome }}</td>
                                <td>{{ $lavagem->st_lavagem }}</td>
                                <td>{{ $lavagem->st_pagamento }}</td>
                                <td>{{ dataDbForm($lavagem->dt_pagamento) }}</td>
                                <td>R$ {{ valorDbForm($lavagem->vl_lavagem) }}</td>
                                <td>R$ {{ valorDbForm($vl_pagamento) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan='7'>Não foram encontrados dados para esta pesquisa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan='5'></td>
                            <td><b>R$ {{ valorDbForm($contador_lavagem) }}</b></td>
                            <td><b>R$ {{ valorDbForm($contador_pagamento) }}</b></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<form id="formulario" target="_blank" action="{{ route('imprimir') }}" method="post">
    @csrf
    <input type="hidden" name="dados" id='form_dados' value="">
</form>

<script>
document.getElementById('botao_imprimir').addEventListener('click', ()=>{
    dados = document.getElementById('div_dados').innerHTML;
    document.getElementById('form_dados').value = dados;
    document.getElementById('formulario').submit();
})
</script>
@endsection
