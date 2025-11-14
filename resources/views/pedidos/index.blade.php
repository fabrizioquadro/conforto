@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-note-edit-outline"></i>
                Pedidos
            </h4>
            <a href="{{ route('pedidos.adicionar') }}" class="btn btn-primary">Adicionar</a>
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
        <div class="table-responsive">
            <table class="tabela-index table" id="table-index">
                <thead class="table-light">
                    <tr>
                        <th></th>
                        <th>Cliente</th>
                        <th>Entrega</th>
                        <th>Recolher</th>
                        <th>Entregador</th>
                        <th>Pagamento</th>
                        <th>Valor Pedido</th>
                        <th>Valor Entrega</th>
                        <th>Valor Pagamento</th>
                        <th>Situação</th>
                    </tr>
                </thead>
                @foreach($pedidos as $pedido)
                    <tr>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                                    <i class="mdi mdi-dots-vertical"></i>
                                </button>
                                <div class="dropdown-menu" data-popper-placement="bottom-end">
                                    <a class="dropdown-item waves-effect" href="{{ route('pedidos.editar', $pedido->id) }}"><i class="mdi mdi-pencil-outline me-1"></i> Editar</a>
                                    <a class="dropdown-item waves-effect" href="{{ route('pedidos.excluir', $pedido->id) }}"><i class="mdi mdi-trash-can-outline me-1"></i> Excluir</a>
                                    <a class="dropdown-item waves-effect" href="{{ route('pedidos.visualizar', $pedido->id) }}"><i class="mdi mdi-eye me-1"></i> Visualizar</a>
                                </div>
                            </div>
                        </td>
                        <td>{{ $pedido->cliente->nome }}</td>
                        <td>{{ dataDbForm($pedido->dt_entrega) }}</td>
                        <td>{{ dataDbForm($pedido->dt_recolher) }}</td>
                        <td>{{ $pedido->entregador ? $pedido->entregador->nome : '' }}</td>
                        <td>{{ $pedido->st_pagamento }}</td>
                        <td>{{ valorDbForm($pedido->vl_pedido) }}</td>
                        <td>{{ valorDbForm($pedido->vl_entrega) }}</td>
                        <td>{{ $pedido->pagamento() ? valorDbForm($pedido->pagamento()->vl_pagamento) : '0,00' }}</td>
                        <td>{{ $pedido->st_pedido }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
<script>
window.addEventListener('load',()=>{
  $('#table-index').DataTable({
    order: [[1, 'asc']],
    "language": {
			"sEmptyTable": "Nenhum registro encontrado",
      "sInfo": "Mostrando de _START_ até _END_ de _TOTAL_ registros",
      "sInfoEmpty": "Mostrando 0 até 0 de 0 registros",
      "sInfoFiltered": "(Filtrados de _MAX_ registros)",
      "sInfoPostFix": "",
      "sInfoThousands": ".",
      "sLengthMenu": "_MENU_ resultados por página",
      "sLoadingRecords": "Carregando...",
      "sProcessing": "Processando...",
      "sZeroRecords": "Nenhum registro encontrado",
      "sSearch": "Pesquisar",
      "oPaginate": {
        "sNext": "Próximo",
        "sPrevious": "Anterior",
        "sFirst": "Primeiro",
        "sLast": "Último"
      },
      "oAria": {
        "sSortAscending": ": Ordenar colunas de forma ascendente",
        "sSortDescending": ": Ordenar colunas de forma descendente"
      }
    }
  });
})

</script>
@endsection
