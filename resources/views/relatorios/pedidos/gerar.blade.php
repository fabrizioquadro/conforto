@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-note-edit-outline"></i>
                Relatórios Pedidos - Gerar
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
                    <b>{{ $filtros['st_pedido'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="st_pagamento">Situação Pagamento:</label><br>
                    <b>{{ $filtros['st_pagamento'] }}</b>
                </div>
                <div class="col-md-2 form-group">
                    <label for="dt_inc_entrega">Entrega Início:</label><br>
                    <b>{{ $filtros['dt_inc_entrega'] }}</b>
                </div>
                <div class="col-md-2 form-group">
                    <label for="dt_fn_entrega">Entrega Final:</label><br>
                    <b>{{ $filtros['dt_fn_entrega'] }}</b>
                </div>
                <div class="col-md-2 form-group">
                    <label for="dt_inc_recolher">Recolher Início:</label><br>
                    <b>{{ $filtros['dt_inc_recolher'] }}</b>
                </div>
                <div class="col-md-2 form-group">
                    <label for="dt_fn_recolher">Recolher Final:</label><br>
                    <b>{{ $filtros['dt_fn_recolher'] }}</b>
                </div>
                <div class="col-md-2 form-group">
                    <label for="dt_inc_pagamento">Pagamento Início:</label><br>
                    <b>{{ $filtros['dt_inc_pagamento'] }}</b>
                </div>
                <div class="col-md-2 form-group">
                    <label for="dt_fn_pagamento">Pagamento Final:</label><br>
                    <b>{{ $filtros['dt_fn_pagamento'] }}</b>
                </div>
                <div class="col-md-6 form-group">
                    <label for="entregador_nome">Entregador:</label><br>
                    <b>{{ $entregador_nome }}</b>
                </div>
            </div>
            <hr>
            <h5 class="card-title">Pedidos</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Data Pedido</th>
                            <th>Cliente</th>
                            <th>Codigo Reserva</th>
                            <th>Data Entrega</th>
                            <th>Data Recolher</th>
                            <th>Situação</th>
                            <th>Pagamento</th>
                            <th>Data Pagamento</th>
                            <th>Valor Pedido</th>
                            <th>Valor Entrega</th>
                            <th>Valor Total</th>
                            <th>Valor Pagamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pedidos as $pedido)
                            @php
                            $vl_pagamento = $pedido->st_pagamento == 'Sim' ? $pedido->pagamento()->vl_pagamento : '0.00';
                            $contador_pagamento += $vl_pagamento;
                            $contador_pedido += $pedido->vl_pedido;
                            $contador_entrega += $pedido->vl_entrega;
                            @endphp
                            <tr>
                                <td>{{ dataDbForm($pedido->dt_pedido) }}</td>
                                <td>{{ $pedido->cliente->nome }}</td>
                                <td>{{ $pedido->codigo_reserva }}</td>
                                <td>{{ dataDbForm($pedido->dt_entrega) }}</td>
                                <td>{{ dataDbForm($pedido->dt_recolher) }}</td>
                                <td>{{ $pedido->st_pedido }}</td>
                                <td>{{ $pedido->st_pagamento }}</td>
                                <td>{{ dataDbForm($pedido->dt_pagamento) }}</td>
                                <td>R$ {{ valorDbForm($pedido->vl_pedido) }}</td>
                                <td>R$ {{ valorDbForm($pedido->vl_entrega) }}</td>
                                <td>R$ {{ valorDbForm($pedido->vl_entrega + $pedido->vl_pedido) }}</td>
                                <td>R$ {{ valorDbForm($vl_pagamento) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan='8'>Não foram encontrados dados para esta pesquisa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan='8'></td>
                            <td><b>R$ {{ valorDbForm($contador_pedido) }}</b></td>
                            <td><b>R$ {{ valorDbForm($contador_entrega) }}</b></td>
                            <td><b>R$ {{ valorDbForm($contador_entrega + $contador_pedido) }}</b></td>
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
