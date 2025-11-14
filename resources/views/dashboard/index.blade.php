@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <h4 class="card-title">
            <i class="menu-icon tf-icons mdi mdi-finance"></i>
            Dashboard
        </h4>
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
        <div class="card card-border-shadow-primary mb-4">
            <div class="card-body">
                <h6 class="card-title">Entregas Agendadas para Hoje.</h6>
                <div class="table-responsive mt-3">
                    <table class="tabela-index table" id="table-index">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th>Cliente</th>
                                <th>Entrega</th>
                                <th>Recolher</th>
                                <th>Pagamento</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        @foreach($entregas as $pedido)
                            <tr>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu" data-popper-placement="bottom-end">
                                            <a class="dropdown-item waves-effect" href="{{ route('pedidos.visualizar', $pedido->id) }}"><i class="mdi mdi-eye me-1"></i> Visualizar</a>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $pedido->cliente->nome }}</td>
                                <td>{{ dataDbForm($pedido->dt_entrega) }}</td>
                                <td>{{ dataDbForm($pedido->dt_recolher) }}</td>
                                <td>{{ $pedido->st_pagamento }}</td>
                                <td>{{ valorDbForm($pedido->vl_pedido) }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
        <div class="card card-border-shadow-primary mb-4">
            <div class="card-body">
                <h6 class="card-title">Pedidos a recolher agendadas para Hoje.</h6>
                <div class="table-responsive mt-3">
                    <table class="tabela-index table" id="table-index">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th>Cliente</th>
                                <th>Entrega</th>
                                <th>Recolher</th>
                                <th>Pagamento</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        @foreach($buscas as $pedido)
                            <tr>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu" data-popper-placement="bottom-end">
                                            <a class="dropdown-item waves-effect" href="{{ route('pedidos.visualizar', $pedido->id) }}"><i class="mdi mdi-eye me-1"></i> Visualizar</a>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $pedido->cliente->nome }}</td>
                                <td>{{ dataDbForm($pedido->dt_entrega) }}</td>
                                <td>{{ dataDbForm($pedido->dt_recolher) }}</td>
                                <td>{{ $pedido->st_pagamento }}</td>
                                <td>{{ valorDbForm($pedido->vl_pedido) }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
        <div class="card card-border-shadow-primary mb-4">
            <div class="card-body">
                <h6 class="card-title">Pagamentos atrasados ou vencendo hoje dos pedidos.</h6>
                <div class="table-responsive mt-3">
                    <table class="tabela-index table" id="table-index">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th>Cliente</th>
                                <th>Entrega</th>
                                <th>Recolher</th>
                                <th>Pagamento</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        @foreach($pagamentos_pedidos as $pedido)
                            <tr>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu" data-popper-placement="bottom-end">
                                            <a class="dropdown-item waves-effect" href="{{ route('pedidos.visualizar', $pedido->id) }}"><i class="mdi mdi-eye me-1"></i> Visualizar</a>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $pedido->cliente->nome }}</td>
                                <td>{{ dataDbForm($pedido->dt_entrega) }}</td>
                                <td>{{ dataDbForm($pedido->dt_recolher) }}</td>
                                <td>{{ $pedido->st_pagamento }}</td>
                                <td>{{ valorDbForm($pedido->vl_pedido) }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
        <div class="card card-border-shadow-primary mb-4">
            <div class="card-body">
                <h6 class="card-title">Pagamentos atrasados ou vencendo hoje das lavagens.</h6>
                <div class="table-responsive mt-3">
                    <table class="tabela-index table" id="table-index">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th>Cliente</th>
                                <th>Lavagem</th>
                                <th>Situação</th>
                                <th>Pagamento</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        @foreach($pagamentos_lavagens as $lavagem)
                            <tr>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu" data-popper-placement="bottom-end">
                                            <a class="dropdown-item waves-effect" href="{{ route('lavagens.visualizar', $lavagem->id) }}"><i class="mdi mdi-eye me-1"></i> Visualizar</a>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $lavagem->cliente->nome }}</td>
                                <td>{{ dataDbForm($lavagem->dt_lavagem) }}</td>
                                <td>{{ $lavagem->st_lavagem }}</td>
                                <td>{{ $lavagem->st_pagamento }}</td>
                                <td>{{ valorDbForm($lavagem->vl_lavagem) }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
        <div class="card card-border-shadow-primary mb-4">
            <div class="card-body">
                <h6 class="card-title">Contas Pagar atrasados ou vencendo hoje.</h6>
                <div class="table-responsive mt-3">
                    <table class="tabela-index table" id="table-index">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th>Vencimento</th>
                                <th>Fornecedor</th>
                                <th>Descrição</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        @foreach($contas as $conta)
                            <tr>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu" data-popper-placement="bottom-end">
                                            <a class="dropdown-item waves-effect" href="{{ route('contas_pagar.editar', $conta->id) }}"><i class="mdi mdi-eye me-1"></i> Editar</a>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ dataDbForm($conta->dt_vencimento) }}</td>
                                <td>{{ $conta->fornecedor }}</td>
                                <td>{{ $conta->descricao }}</td>
                                <td>{{ valorDbForm($conta->vl_conta) }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
