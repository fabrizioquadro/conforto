@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-note-edit-outline"></i>
                Visualizar Pedido
            </h4>
            <div class="">
                <a href="{{ route('pedidos.editar', $pedido->id) }}" class="btn btn-label-secondary waves-effect">Editar</a>
                <button type="button" id="botao_imprimir" class="btn btn-primary">Imprimir</button>
            </div>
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
        @if($pedido->st_pagamento == "Não" && $pedido->st_pedido != 'Orçamento')
        <form action="{{ route('pedidos.setar_pagamento') }}" method="post">
            @csrf
            <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
            <div class="card card-border-shadow-primary mb-4">
                <div class="card-body">
                    <h5 class="card-title">Setar Pagamento</h5>
                    <div class="row mt-3 gy-4">
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input required class="form-control" type="date" id="dt_pagamento" name="dt_pagamento" value="{{ date('Y-m-d') }}"/>
                                <label for="dt_pagamento">Data Pagamento:</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3 gy-4">
                        <div class="col-md-4">
                            <div class="form-floating form-floating-outline">
                                <input onblur="calcula_total_pagamento()" required class="form-control" type="text" id="vl_desconto" name="vl_desconto" value="0,00" onkeypress="return(MascaraMoeda(this,'.',',',event))"/>
                                <label for="vl_desconto">Desconto:</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating form-floating-outline">
                                <input onblur="calcula_total_pagamento()" required class="form-control" type="text" id="vl_adicional" name="vl_adicional" value="0,00" onkeypress="return(MascaraMoeda(this,'.',',',event))"/>
                                <label for="vl_adicional">Adicional:</label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-floating form-floating-outline">
                                <input readonly required class="form-control" type="text" id="vl_pagamento" name="vl_pagamento" value="{{ valorDbForm($pedido->vl_pedido + $pedido->vl_entrega) }}"/>
                                <label for="vl_pagamento">Pagamento:</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input required class="form-control" type="text" id="forma_pagamento" name="forma_pagamento"/>
                                <label for="forma_pagamento">Forma Pagamento:</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <textarea class="form-control h-px-100" id="obs_pagamento" name="obs_pagamento"></textarea>
                                <label for="obs_pagamento">Observação Pgt:</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Salvar</button>
                    </div>
                </div>
            </div>
        </form>
        @endif
        @if($pedido->st_pedido == "Agendado")
        <form action="{{ route('pedidos.setar_entrega') }}" method="post">
            @csrf
            <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
            <div class="card card-border-shadow-primary mb-4">
                <div class="card-body">
                    <h5 class="card-title">Setar Entrega</h5>
                    <div class="row mt-3 gy-4">
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input required class="form-control" type="date" id="dt_entrega" name="dt_entrega" value="{{ $pedido->dt_entrega }}"/>
                                <label for="dt_entrega">Data Entrega:</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input required class="form-control" type="date" id="dt_recolher" name="dt_recolher" value="{{ $pedido->dt_recolher }}"/>
                                <label for="dt_recolher">Data Recolher:</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Salvar</button>
                    </div>
                </div>
            </div>
        </form>
        @endif
        @if($pedido->st_pedido == "Entregue")
        <form action="{{ route('pedidos.setar_recolher') }}" method="post">
            @csrf
            <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
            <div class="card card-border-shadow-primary mb-4">
                <div class="card-body">
                    <h5 class="card-title">Setar Recolher</h5>
                    <div class="row mt-3 gy-4">
                        <div class="col-md-6">
                            <div class="form-floating form-floating-outline">
                                <input required class="form-control" type="date" id="dt_recolher" name="dt_recolher" value="{{ $pedido->dt_recolher }}"/>
                                <label for="dt_recolher">Data Recolher:</label>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-2">Salvar</button>
                    </div>
                </div>
            </div>
        </form>
        @endif
        <div id="div_dados">
            <div class="card card-border-shadow-primary mb-4">
                <div class="card-body">
                    <h5 class="card-title">Cliente</h5>
                    <div class="row mt-3 gy-4">
                        <div class="col-md-6 form-group">
                            <label for="">Cliente:</label><br>
                            <b>{{ $pedido->cliente->nome }}</b>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="">Cpf:</label><br>
                            <b>{{ $pedido->cliente->cpf }}</b>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="">Email:</label><br>
                            <b>{{ $pedido->cliente->email }}</b>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="">Telefone:</label><br>
                            <b>{{ $pedido->cliente->telefone }}</b>
                        </div>
                        <div class="col-md-9 form-group">
                            <label for="">Endereço:</label><br>
                            <b>{{ $pedido->cliente->endereco }}</b>
                        </div>
                        @if($pedido->cliente->obs)
                            <div class="col-md-12 form-group">
                                <label for="">Observação:</label><br>
                                <b>{{ $pedido->cliente->obs }}</b>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card card-border-shadow-primary mb-4">
                <div class="card-body">
                    <h5 class="card-title">Pedido</h5>
                    <div class="row mt-3 gy-4">
                        <div class="col-md-4 form-group">
                            <label for="">Data Pedido:</label><br>
                            <b>{{ dataDbForm($pedido->dt_pedido) }}</b>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="">Data Entrega:</label><br>
                            <b>{{ dataDbForm($pedido->dt_entrega) }}</b>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="">Data Recolher:</label><br>
                            <b>{{ dataDbForm($pedido->dt_recolher) }}</b>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="">Entregador:</label><br>
                            <b>{{ $pedido->entregador ? $pedido->entregador->nome : '' }}</b>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="">Valor Entrega:</label><br>
                            <b>{{ valorDbForm($pedido->vl_entrega) }}</b>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="">Situação:</label><br>
                            <b>{{ $pedido->st_pedido }}</b>
                        </div>
                        <div class="col-md-9 form-group">
                            <label for="">Endereço de Entrega:</label><br>
                            <b>{{ $pedido->ds_entrega }}</b>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="">Código Reserva:</label><br>
                            <b>{{ $pedido->codigo_reserva }}</b>
                        </div>
                        @if($pedido->obs)
                            <div class="col-md-12 form-group">
                                <label for="">Observação:</label><br>
                                <b>{{ $pedido->obs }}</b>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card card-border-shadow-primary mb-4">
                <div class="card-body">
                    <h5 class="card-title">Produtos</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead class="table-light">
                                <tr>
                                    <th>Produto</th>
                                    <th>Quantidade</th>
                                    <th>Unitário</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pedido->produtos as $prod)
                                    @php
                                    $retorno = $prod->produto->get_estoque_data($prod->dt_entrega);
                                    if($retorno > 0){
                                        $color = "";
                                    }
                                    else{
                                        $color = 'red';
                                    }
                                    @endphp
                                    <tr>
                                        <td style="width: 40% !important; color: {{$color}}">{{ $prod->produto->nome }}</td>
                                        <td style='color: {{$color}}'>{{ $prod->quantidade }} {{ $retorno < 0 ? "/".abs($retorno) : '' }}</td>
                                        <td style='color: {{$color}}'>R$ {{ valorDbForm($prod->vl_unit) }}</td>
                                        <td style='color: {{$color}}'>R$ {{ valorDbForm($prod->vl_total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3"><b>Total Pedido</b></td>
                                    <td><b>R${{ valorDbForm($pedido->vl_pedido) }}</b></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                </div>
            </div>
            <div class="card card-border-shadow-primary mb-4">
                <div class="card-body">
                    <h5 class="card-title">Pagamento</h5>
                    <div class="row mt-3 gy-4">
                        <div class="col-md-9 form-group">
                            <label for="">Situação Pagamento:</label><br>
                            <b>{{ $pedido->st_pagamento }}</b>
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="">Data Pagamento:</label><br>
                            <b>{{ dataDbForm($pedido->dt_pagamento) }}</b>
                        </div>
                    </div>
                    @if($pedido->st_pagamento == 'Sim')
                        <div class="row mt-3 gy-4">
                            <div class="col-md-4 form-group">
                                <label for="">Desconto:</label><br>
                                <b>{{ valorDbForm($pedido->pagamento()->vl_desconto) }}</b>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="">Adicional:</label><br>
                                <b>{{ valorDbForm($pedido->pagamento()->vl_adicional) }}</b>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="">Pagamento:</label><br>
                                <b>{{ valorDbForm($pedido->pagamento()->vl_pagamento) }}</b>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="">Forma Pagamento:</label><br>
                                <b>{{ $pedido->pagamento()->forma_pagamento }}</b>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="">Observação:</label><br>
                                <b>{{ $pedido->pagamento()->obs }}</b>
                            </div>
                        </div>
                    @endif
                </div>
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

<script>
var vl_pedido = parseFloat({{ $pedido->vl_pedido }});

function calcula_total_pagamento(){
    vl_desconto = document.getElementById('vl_desconto').value;
    vl_adicional = document.getElementById('vl_adicional').value;

    vl_desconto = vl_desconto.replaceAll('.','');
    vl_desconto = parseFloat(vl_desconto.replace(',','.'));

    vl_adicional = vl_adicional.replaceAll('.','');
    vl_adicional = parseFloat(vl_adicional.replace(',','.'));

    vl_pagamento = vl_pedido + vl_adicional - vl_desconto;
    vl_pagamento = vl_pagamento.toFixed(2);
    vl_pagamento = vl_pagamento.replace('.',',');

    document.getElementById('vl_pagamento').value = vl_pagamento;
}
</script>
@endsection
