@extends('layout.sistema')

@section('conteudo')
<style media="screen">
.form-select, .input-group-text{
    height: 45px !important;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background: none; /* Remove a seta */
  }
</style>
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-note-edit-outline"></i>
                Editar Pedido
            </h4>
        </div>
        <hr>
        <form action="{{ route('pedidos.update') }}" method="post">
            @csrf
            <input type="hidden" name="pedido_id" value="{{ $pedido->id }}">
            <input type="hidden" name="contador_produtos" id="contador_produtos" value="1">
            <input type="hidden" name="array_produtos_excluir" id="array_produtos_excluir" value="">
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-8">
                    <div class="form-floating form-floating-outline" id="div_cliente">
                        <select onchange="busca_endereco()" required class="form-select combobox" id="cliente_id" name="cliente_id">
                            <option value="">Opções</option>
                            @foreach($clientes as $cliente)
                                <option @if($cliente->id == $pedido->cliente_id) selected @endif data-endereco='{{ $cliente->endereco }}' value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                            @endforeach
                        </select>
                        <label for="cliente_id">Cliente:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn rounded-pill btn-outline-secondary waves-effect" id="botao_adicionar_cliente">Novo Cliente</button>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_entrega" name="dt_entrega" value="{{ $pedido->dt_entrega }}"/>
                        <label for="dt_entrega">Entrega em:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_recolher" name="dt_recolher" value="{{ $pedido->dt_recolher }}"/>
                        <label for="dt_recolher">Recolher em:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline" id="div_cliente">
                        <select required class="form-select" id="entregador_id" name="entregador_id">
                            <option value="">Opções</option>
                            @foreach($entregadores as $entregador)
                                <option @if($entregador->id == $pedido->entregador_id) selected @endif value="{{ $entregador->id }}">{{ $entregador->nome }}</option>
                            @endforeach
                        </select>
                        <label for="entregador_id">Entregador:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input onblur="calcula_total_pagamento()" required class="form-control" type="text" id="vl_entrega" name="vl_entrega" value="{{ valorDbForm($pedido->vl_entrega) }}" onkeypress="return(MascaraMoeda(this,'.',',',event))">
                        <label for="vl_entrega">Valor Entrega:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="ds_entrega" name="ds_entrega" value="{{ $pedido->ds_entrega }}"/>
                        <label for="ds_entrega">Endereço Entrega:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="text" id="codigo_reserva" name="codigo_reserva" value="{{ $pedido->codigo_reserva }}"/>
                        <label for="codigo_reserva">Codigo Reserva:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <select required class="form-select" id="st_pedido" name="st_pedido">
                            <option @if($pedido->st_pedido == "Agendado") selected @endif value="Agendado">Agendado</option>
                            <option @if($pedido->st_pedido == "Entregue") selected @endif value="Entregue">Entregue</option>
                            <option @if($pedido->st_pedido == "Finalizado") selected @endif value="Finalizado">Finalizado</option>
                            <option @if($pedido->st_pedido == "Orçamento") selected @endif value="Orçamento">Orçamento</option>
                        </select>
                        <label for="st_pedido">Situação Pedido:</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <textarea class="form-control h-px-100" id="obs" name="obs">{{ $pedido->obs }}</textarea>
                        <label for="obs">Observação:</label>
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <h5 class="card-title">Produtos</h5>
                <button type="button" class="btn btn-sm rounded-pill btn-outline-secondary waves-effect" id="botao_adicionar_produto">+ Produto</button>
            </div>
            <div class="table-responsive mt-3">
                <table class="table">
                    <thead class="table-light">
                        <tr>
                            <th>Produto</th>
                            <th>Tipo</th>
                            <th>Quantidade</th>
                            <th>Unitário</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="tabela_produtos">
                        @foreach($pedido->produtos as $prod)
                            @php
                            if($prod->vl_unit > $prod->produto->valor_aluguel_atacado){
                                $varejo = 'selected';
                                $atacado = '';
                            }
                            else{
                                $varejo = '';
                                $atacado = 'selected';
                            }
                            @endphp
                            <tr id="linha_produto_cad_{{ $prod->id }}">
                                <td style="width: 30% !important">
                                    <select onchange="seta_valor_produto_cad({{ $prod->id }})" required name="produto_id_cad_{{ $prod->id }}" id="produto_id_cad_{{ $prod->id }}" class="form-control">
                                        <option data-valor='0,00' value="">Opções</option>
                                        @foreach($produtos as $produto)
                                            <option @if($produto->id == $prod->produto_id) selected @endif data-valor_varejo='{{ valorDbForm($produto->valor_aluguel_varejo) }}' data-valor_atacado='{{ valorDbForm($produto->valor_aluguel_atacado) }}' value="{{ $produto->id }}">{{ $produto->nome }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td style="width: 15% !important">
                                    <select onchange="seta_valor_produto_cad({{ $prod->id }})" required name="tipo_cad_{{ $prod->id }}" id="tipo_cad_{{ $prod->id }}" class="form-control">
                                        <option {{ $varejo }} value="Varejo">Varejo</option>
                                        <option {{ $atacado }} value="Atacado">Atacado</option>
                                    </select>
                                </td>
                                <td> <input required type="number" onblur="calcula_total_linha_cad({{ $prod->id }})" name="quantidade_cad_{{ $prod->id }}" id="quantidade_cad_{{ $prod->id }}" class="form-control" value="{{ $prod->quantidade }}"> </td>
                                <td> <input required type="text" onblur="calcula_total_linha_cad({{ $prod->id }})" name="vl_unit_cad_{{ $prod->id }}" id="vl_unit_cad_{{ $prod->id }}" class="form-control" onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ valorDbForm($prod->vl_unit) }}"> </td>
                                <td> <input required readonly type="text" name="vl_total_cad_{{ $prod->id }}" id="vl_total_cad_{{ $prod->id }}" class="form-control total_linha" value="{{ valorDbForm($prod->vl_total) }}"> </td>
                                <td>
                                    <button title="Excluir Produto" onclick="excluir_produto_cad({{ $prod->id }})" type="button" class="btn rounded-pill btn-icon btn-outline-danger waves-effect">
                                        <span class="tf-icons mdi mdi-delete"></span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="linha_produto_1">
                            <td style="width: 30% !important">
                                <select onchange="seta_valor_produto(1)" required name="produto_id_1" id="produto_id_1" class="form-control">
                                    <option data-valor='0,00' value="">Opções</option>
                                    @foreach($produtos as $produto)
                                        <option data-valor_varejo='{{ valorDbForm($produto->valor_aluguel_varejo) }}' data-valor_atacado='{{ valorDbForm($produto->valor_aluguel_atacado) }}' value="{{ $produto->id }}">{{ $produto->nome }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td style="width: 15% !important">
                                <select onchange="seta_valor_produto(1)" required name="tipo_1" id="tipo_1" class="form-control">
                                    <option value="Varejo">Varejo</option>
                                    <option value="Atacado">Atacado</option>
                                </select>
                            </td>
                            <td> <input required type="number" onblur="calcula_total_linha(1)" name="quantidade_1" id="quantidade_1" class="form-control"> </td>
                            <td> <input required type="text" onblur="calcula_total_linha(1)" name="vl_unit_1" id="vl_unit_1" class="form-control" onkeypress="return(MascaraMoeda(this,'.',',',event))"> </td>
                            <td> <input required readonly type="text" name="vl_total_1" id="vl_total_1" class="form-control total_linha"> </td>
                            <td>
                                <button title="Excluir Produto" onclick="excluir_produto(1)" type="button" class="btn rounded-pill btn-icon btn-outline-danger waves-effect">
                                    <span class="tf-icons mdi mdi-delete"></span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="row mt-3 gy-4">
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input readonly required class="form-control" type="text" id="vl_pedido" name="vl_pedido" value="{{ valorDbForm($pedido->vl_pedido) }}"/>
                        <label for="vl_pedido">Total Pedido:</label>
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <h5 class="card-title">Pagamento</h5>
            </div>
            <div class="row mt-3 gy-4">
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <select required class="form-select" id="st_pagamento" name="st_pagamento">
                            <option @if($pedido->st_pagamento == "Não") selected @endif value="Não">Não</option>
                            <option @if($pedido->st_pagamento == "Sim") selected @endif value="Sim">Sim</option>
                        </select>
                        <label for="st_pagamento">Situação Pagamento:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_pagamento" name="dt_pagamento" value="{{ $pedido->dt_pagamento }}"/>
                        <label for="dt_pagamento">Data Pagamento:</label>
                    </div>
                </div>
                @php
                $vl_desconto = '0,00';
                $vl_adicional = '0,00';
                $vl_pagamento = valorDbForm($pedido->vl_pedido + $pedido->vl_entrega);
                $forma_pagamento = "";
                $obs_pagamento = "";

                if($pedido->st_pagamento == "Sim"){
                    $vl_desconto = valorDbForm($pedido->pagamento()->vl_desconto);
                    $vl_adicional = valorDbForm($pedido->pagamento()->vl_adicional);
                    $vl_pagamento = valorDbForm($pedido->pagamento()->vl_pagamento);
                    $forma_pagamento = $pedido->pagamento()->forma_pagamento;
                    $obs_pagamento = $pedido->pagamento()->obs;
                }

                @endphp
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input @if($pedido->st_pagamento == "Sim") required @else disabled @endif onblur="calcula_total_pagamento()" class="form-control" type="text" id="vl_desconto" name="vl_desconto" onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ $vl_desconto }}"/>
                        <label for="vl_desconto">Desconto:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input @if($pedido->st_pagamento == "Sim") required @else disabled @endif onblur="calcula_total_pagamento()" class="form-control" type="text" id="vl_adicional" name="vl_adicional" onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ $vl_adicional }}"/>
                        <label for="vl_adicional">Adicional:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input @if($pedido->st_pagamento == "Sim") required @else disabled @endif class="form-control" type="text" id="vl_pagamento" name="vl_pagamento" value="{{ $vl_pagamento }}"/>
                        <label for="vl_pagamento">Pagamento:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input @if($pedido->st_pagamento == "Sim") required @else disabled @endif class="form-control" type="text" id="forma_pagamento" name="forma_pagamento" value="{{ $forma_pagamento }}"/>
                        <label for="forma_pagamento">Forma Pagamento:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <textarea  @if($pedido->st_pagamento == "Não") disabled @endif class="form-control h-px-100" id="obs_pagamento" name="obs_pagamento">{{ $obs_pagamento }}</textarea>
                        <label for="obs_pagamento">Observação Pgt:</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Salvar</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modal_cliente" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="backDropModalTitle">Adicionar Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mt-2 gy-4">
                    <div class="col-md-8">
                        <div class="form-floating form-floating-outline">
                            <input class="form-control" type="text" id="modal_cliente_nome"/>
                            <label for="modal_cliente_nome">Nome:</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-floating form-floating-outline">
                            <input class="form-control" type="text" id="modal_cliente_cpf" maxlength="14" onkeypress="formatar('###.###.###-##', this)"/>
                            <label for="modal_cliente_cpf">CPF:</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-floating form-floating-outline">
                            <input class="form-control" type="email" id="modal_cliente_email"/>
                            <label for="modal_cliente_email">E-mail:</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-floating form-floating-outline">
                            <input class="form-control" type="text" id="modal_cliente_telefone" maxlength="15" onkeypress="mascara( this, mtel )"/>
                            <label for="modal_cliente_telefone">Telefone:</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating form-floating-outline">
                            <input class="form-control" type="text" id="modal_cliente_endereco"/>
                            <label for="modal_cliente_endereco">Endereço:</label>
                        </div>
                    </div>
                </div>
                <div class="mb-3 mt-3">
                    <button class="btn btn-primary" id="botao_salvar_cliente" type="button">Adicionar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
var modalCliente;
window.addEventListener('load',()=>{
    $('.combobox').combobox();
});

document.getElementById('botao_adicionar_cliente').addEventListener('click', ()=>{
    modalCliente = new bootstrap.Modal(document.getElementById('modal_cliente'));
    modalCliente.show();
});

document.getElementById('botao_salvar_cliente').addEventListener('click', ()=>{
    nome = document.getElementById('modal_cliente_nome').value;
    cpf = document.getElementById('modal_cliente_cpf').value;
    email = document.getElementById('modal_cliente_email').value;
    telefone = document.getElementById('modal_cliente_telefone').value;
    endereco = document.getElementById('modal_cliente_endereco').value;

    if(nome != ""){
        $.getJSON(
            "{{ route('pedidos.adicionar_cliente') }}",
            {
                nome : nome,
                cpf : cpf,
                email : email,
                telefone : telefone,
                endereco : endereco,
            },
            function(json){
                document.getElementById('div_cliente').innerHTML = json.html;
                document.getElementById('ds_entrega').value = json.endereco;
                $('.combobox').combobox();
                modalCliente.hide();
            }
        );
    }
    else{
        alert("É necessário informar o nome.");
    }
});

function busca_endereco(){
    select = document.getElementById('cliente_id');
    option = select.children[select.selectedIndex];
    endereco = option.dataset.endereco;

    document.getElementById('ds_entrega').value = endereco;
}

function seta_valor_produto_cad(id){
    select = document.getElementById('produto_id_cad_' + id);
    option = select.children[select.selectedIndex];
    if(document.getElementById('tipo_cad_' + id).value == "Varejo"){
        valor = option.dataset.valor_varejo;
    }
    else if(document.getElementById('tipo_cad_' + id).value == "Atacado"){
        valor = option.dataset.valor_atacado;
    }

    document.getElementById('vl_unit_cad_' + id).value = valor;
    calcula_total_linha_cad(id);
}

function seta_valor_produto(linha){
    select = document.getElementById('produto_id_' + linha);
    option = select.children[select.selectedIndex];
    if(document.getElementById('tipo_' + linha).value == "Varejo"){
        valor = option.dataset.valor_varejo;
    }
    else if(document.getElementById('tipo_' + linha).value == "Atacado"){
        valor = option.dataset.valor_atacado
    }

    document.getElementById('vl_unit_' + linha).value = valor;
    calcula_total_linha(linha);
}

function calcula_total_linha_cad(id){
    quantidade = document.getElementById('quantidade_cad_' + id).value;
    unitario = document.getElementById('vl_unit_cad_' + id).value;

    if(quantidade != "" && unitario != ""){
        quantidade = parseInt(quantidade);
        unitario = unitario.replaceAll('.','');
        unitario = parseFloat(unitario.replaceAll(',','.'));

        total = quantidade * unitario;
        total = total.toFixed(2);
        total = total.replace('.',',');

        document.getElementById('vl_total_cad_' + id).value = total;
    }
    else{
        document.getElementById('vl_total_cad_' + id).value = '';
    }

    calcula_total();
}

function calcula_total_linha(linha){
    quantidade = document.getElementById('quantidade_' + linha).value;
    unitario = document.getElementById('vl_unit_' + linha).value;

    if(quantidade != "" && unitario != ""){
        quantidade = parseInt(quantidade);
        unitario = unitario.replaceAll('.','');
        unitario = parseFloat(unitario.replaceAll(',','.'));

        total = quantidade * unitario;
        total = total.toFixed(2);
        total = total.replace('.',',');

        document.getElementById('vl_total_' + linha).value = total;
    }
    else{
        document.getElementById('vl_total_' + linha).value = '';
    }

    calcula_total();
}

function calcula_total(){
    let somatorio = 0;
    let variavel = "input.total_linha";

    inputs = document.querySelectorAll(variavel);
    [].forEach.call(inputs, function(input) {
        if(input.value != ""){
            pag = input.value;
            pag = pag.replaceAll('.','');
            pag = pag.replace(',','.');
            pag = parseFloat(pag);
            somatorio = somatorio + pag;
        }
    });

    somatorio = somatorio.toFixed(2);
    somatorio = somatorio.replace('.',',');

    document.getElementById('vl_pedido').value = somatorio;
    calcula_total_pagamento();
}

function excluir_produto(linha){
    document.getElementById('linha_produto_' + linha).remove();
    calcula_total();
}

function excluir_produto_cad(id){
    document.getElementById('array_produtos_excluir').value = document.getElementById('array_produtos_excluir').value + "-" + id;
    document.getElementById('linha_produto_cad_' + id).remove();
    calcula_total();
}

document.getElementById('botao_adicionar_produto').addEventListener('click', ()=>{
    contador = parseInt(document.getElementById('contador_produtos').value);
    contador++;
    document.getElementById('contador_produtos').value = contador;
    tr = document.createElement('tr');
    tr.setAttribute('id', 'linha_produto_' + contador);
    tr.innerHTML = `
    <td style="width: 30% !important">
        <select onchange="seta_valor_produto(${contador})" required name="produto_id_${contador}" id="produto_id_${contador}" class="form-control">
            <option data-valor='0,00' value="">Opções</option>
            @foreach($produtos as $produto)
                <option data-valor_varejo='{{ valorDbForm($produto->valor_aluguel_varejo) }}' data-valor_atacado='{{ valorDbForm($produto->valor_aluguel_atacado) }}' value="{{ $produto->id }}">{{ $produto->nome }}</option>
            @endforeach
        </select>
    </td>
    <td style="width: 15% !important">
        <select onchange="seta_valor_produto(${contador})" required name="tipo_${contador}" id="tipo_${contador}" class="form-control">
            <option value="Varejo">Varejo</option>
            <option value="Atacado">Atacado</option>
        </select>
    </td>
    <td> <input required type="number" onblur="calcula_total_linha(${contador})" name="quantidade_${contador}" id="quantidade_${contador}" class="form-control"> </td>
    <td> <input required type="text" onblur="calcula_total_linha(${contador})" name="vl_unit_${contador}" id="vl_unit_${contador}" class="form-control" onkeypress="return(MascaraMoeda(this,'.',',',event))"> </td>
    <td> <input required readonly type="text" name="vl_total_${contador}" id="vl_total_${contador}" class="form-control total_linha"> </td>
    <td>
        <button title="Excluir Produto" onclick="excluir_produto(${contador})" type="button" class="btn rounded-pill btn-icon btn-outline-danger waves-effect">
            <span class="tf-icons mdi mdi-delete"></span>
        </button>
    </td>
    `;
    document.getElementById('tabela_produtos').appendChild(tr);
})

document.getElementById('st_pagamento').addEventListener('change', (e)=>{
    dt_pagamento = document.getElementById('dt_pagamento');
    vl_desconto = document.getElementById('vl_desconto');
    vl_adicional = document.getElementById('vl_adicional');
    vl_pagamento = document.getElementById('vl_pagamento');
    forma_pagamento = document.getElementById('forma_pagamento');
    obs_pagamento = document.getElementById('obs_pagamento');

    if(e.target.value == "Sim"){
        vl_desconto.removeAttribute('disabled');
        vl_adicional.removeAttribute('disabled');
        vl_pagamento.removeAttribute('disabled');
        forma_pagamento.removeAttribute('disabled');
        obs_pagamento.removeAttribute('disabled');

        vl_desconto.setAttribute('required','required');
        vl_adicional.setAttribute('required','required');
        vl_pagamento.setAttribute('required','required');
        vl_pagamento.setAttribute('readonly','readonly');
        forma_pagamento.setAttribute('required','required');
    }
    else{
        vl_desconto.removeAttribute('required');
        vl_adicional.removeAttribute('required');
        vl_pagamento.removeAttribute('required');
        forma_pagamento.removeAttribute('required');

        vl_desconto.setAttribute('disabled','disabled');
        vl_adicional.setAttribute('disabled','disabled');
        vl_pagamento.setAttribute('disabled','disabled');
        forma_pagamento.setAttribute('disabled','disabled');
        obs_pagamento.setAttribute('disabled','disabled');
    }
})

function calcula_total_pagamento(){
    vl_entrega = document.getElementById('vl_entrega').value;
    vl_pedido = document.getElementById('vl_pedido').value;
    vl_desconto = document.getElementById('vl_desconto').value;
    vl_adicional = document.getElementById('vl_adicional').value;

    vl_entrega = vl_entrega.replaceAll('.','');
    vl_entrega = parseFloat(vl_entrega.replace(',','.'));

    vl_pedido = vl_pedido.replaceAll('.','');
    vl_pedido = parseFloat(vl_pedido.replace(',','.'));

    vl_desconto = vl_desconto.replaceAll('.','');
    vl_desconto = parseFloat(vl_desconto.replace(',','.'));

    vl_adicional = vl_adicional.replaceAll('.','');
    vl_adicional = parseFloat(vl_adicional.replace(',','.'));

    vl_pagamento = vl_pedido + vl_entrega + vl_adicional - vl_desconto;
    vl_pagamento = vl_pagamento.toFixed(2);
    vl_pagamento = vl_pagamento.replace('.',',');

    document.getElementById('vl_pagamento').value = vl_pagamento;
}

</script>
@endsection
