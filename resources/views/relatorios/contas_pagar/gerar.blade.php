@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-cash-minus"></i>
                Relatórios Contas Pagar - Gerar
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
                <div class="col-md-8 form-group">
                    <label for="cliente_id">Fornecedor:</label><br>
                    <b>{{ $dados['fornecedor'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="st_pedido">Situação:</label><br>
                    <b>{{ $dados['st_conta'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_inc_entrega">Vencimento Início:</label><br>
                    <b>{{ $dados['dt_inc_vencimento'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_fn_entrega">Vencimento Final:</label><br>
                    <b>{{ $dados['dt_fn_vencimento'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_inc_pagamento">Pagamento Início:</label><br>
                    <b>{{ $dados['dt_inc_pagamento'] }}</b>
                </div>
                <div class="col-md-3 form-group">
                    <label for="dt_fn_pagamento">Pagamento Final:</label><br>
                    <b>{{ $dados['dt_fn_pagamento'] }}</b>
                </div>
            </div>
            <hr>
            <h5 class="card-title">Contas Pagar</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Vencimento</th>
                            <th>Fornecedor</th>
                            <th>Descrição</th>
                            <th>Valor Conta</th>
                            <th>Situação</th>
                            <th>Data Pagamento</th>
                            <th>Valor Pagamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($contas as $conta)
                            @php
                            $contador_pagamento += $conta->vl_pagamento;
                            $contador_conta += $conta->vl_conta;
                            @endphp
                            <tr>
                                <td>{{ dataDbForm($conta->dt_vencimento) }}</td>
                                <td>{{ $conta->fornecedor }}</td>
                                <td>{{ $conta->descricao }}</td>
                                <td>R$ {{ valorDbForm($conta->vl_conta) }}</td>
                                <td>{{ $conta->st_conta }}</td>
                                <td>{{ dataDbForm($conta->dt_pagamento) }}</td>
                                <td>R$ {{ valorDbForm($conta->vl_pagamento) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan='7'>Não foram encontrados dados para esta pesquisa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan='3'></td>
                            <td><b>R$ {{ valorDbForm($contador_conta) }}</b></td>
                            <td></td>
                            <td></td>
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
