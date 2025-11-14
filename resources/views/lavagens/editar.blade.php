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
                <i class="menu-icon tf-icons mdi mdi-washing-machine"></i>
                Editar Lavagem
            </h4>
        </div>
        <hr>
        <form action="{{ route('lavagens.update') }}" method="post">
            @csrf
            <input type="hidden" name="lavagem_id" value="{{ $lavagem->id }}">
            <input type="hidden" name="contador_produtos" id="contador_produtos" value="1">
            <input type="hidden" name="produtos_excluir" id="produtos_excluir" value="">
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-8">
                    <div class="form-floating form-floating-outline" id="div_cliente">
                        <select required class="form-select combobox" id="cliente_id" name="cliente_id">
                            <option value="">Opções</option>
                            @foreach($clientes as $cliente)
                                <option @if($lavagem->cliente_id == $cliente->id) selected @endif value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                            @endforeach
                        </select>
                        <label for="cliente_id">Cliente:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn rounded-pill btn-outline-secondary waves-effect" id="botao_adicionar_cliente">Novo Cliente</button>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_lavagem" name="dt_lavagem" value="{{ $lavagem->dt_lavagem }}"/>
                        <label for="dt_lavagem">Data:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select required class="form-select" id="st_lavagem" name="st_lavagem">
                            <option @if($lavagem->st_lavagem == "Agendado") selected @endif value="Agendado">Agendado</option>
                            <option @if($lavagem->st_lavagem == "Entregue") selected @endif value="Entregue">Entregue</option>
                            <option @if($lavagem->st_lavagem == "Finalizado") selected @endif value="Finalizado">Finalizado</option>
                        </select>
                        <label for="st_lavagem">Situação Lavagem:</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <textarea class="form-control h-px-100" id="obs" name="obs">{{ $lavagem->obs }}</textarea>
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
                            <th>Quantidade</th>
                            <th>Unitário</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="tabela_produtos">
                        @foreach($lavagem->produtos as $prod)
                            <tr id="linha_produto_cad_{{ $prod->id }}">
                                <td style="width: 40% !important">
                                    <select onchange="seta_valor_produto_cad({{ $prod->id }})" required name="produto_id_cad_{{ $prod->id }}" id="produto_id_cad_{{ $prod->id }}" class="form-control">
                                        <option data-valor='0,00' value="">Opções</option>
                                        @foreach($produtos as $produto)
                                            <option @if($produto->id == $prod->produto_id) selected @endif data-valor='{{ valorDbForm($produto->valor_lavagem) }}' value="{{ $produto->id }}">{{ $produto->nome }}</option>
                                        @endforeach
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
                            <td style="width: 40% !important">
                                <select onchange="seta_valor_produto(1)" required name="produto_id_1" id="produto_id_1" class="form-control">
                                    <option data-valor='0,00' value="">Opções</option>
                                    @foreach($produtos as $produto)
                                        <option data-valor='{{ valorDbForm($produto->valor_lavagem) }}' value="{{ $produto->id }}">{{ $produto->nome }}</option>
                                    @endforeach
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
                        <input readonly required class="form-control" type="text" id="vl_lavagem" name="vl_lavagem" value="{{ valorDbForm($lavagem->vl_lavagem) }}"/>
                        <label for="vl_lavagem">Total Lavagem:</label>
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
                            <option @if($lavagem->st_pagamento == "Não") selected @endif value="Não">Não</option>
                            <option @if($lavagem->st_pagamento == "Sim") selected @endif value="Sim">Sim</option>
                        </select>
                        <label for="st_pagamento">Situação Pagamento:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_pagamento" name="dt_pagamento" value="{{ $lavagem->dt_pagamento }}"/>
                        <label for="dt_pagamento">Data Pagamento:</label>
                    </div>
                </div>
                @php
                if($lavagem->st_pagamento == "Sim"){
                    $controle = "required";
                }
                else{
                    $controle = "disabled";
                }
                @endphp
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input onblur="calcula_total_pagamento()" {{ $controle }} class="form-control" type="text" id="vl_desconto" name="vl_desconto" value="{{ valorDbForm($lavagem->vl_desconto) }}" onkeypress="return(MascaraMoeda(this,'.',',',event))"/>
                        <label for="vl_desconto">Desconto:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input onblur="calcula_total_pagamento()" {{ $controle }} class="form-control" type="text" id="vl_adicional" name="vl_adicional" value="{{ valorDbForm($lavagem->vl_adicional) }}" onkeypress="return(MascaraMoeda(this,'.',',',event))"/>
                        <label for="vl_adicional">Adicional:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input {{ $controle }} class="form-control" type="text" id="vl_pagamento" name="vl_pagamento" value="{{ valorDbForm($lavagem->vl_pagamento) }}"/>
                        <label for="vl_pagamento">Pagamento:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input {{ $controle }} class="form-control" type="text" id="forma_pagamento" name="forma_pagamento" value="{{ $lavagem->forma_pagamento }}"/>
                        <label for="forma_pagamento">Forma Pagamento:</label>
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
                $('.combobox').combobox();
                modalCliente.hide();
            }
        );
    }
    else{
        alert("É necessário informar o nome.");
    }
});

function seta_valor_produto(linha){
    select = document.getElementById('produto_id_' + linha);
    option = select.children[select.selectedIndex];
    valor = option.dataset.valor;

    document.getElementById('vl_unit_' + linha).value = valor;
    calcula_total_linha(linha);
}

function seta_valor_produto_cad(prod){
    select = document.getElementById('produto_id_cad_' + prod);
    option = select.children[select.selectedIndex];
    valor = option.dataset.valor;

    document.getElementById('vl_unit_cad_' + prod).value = valor;
    calcula_total_linha_cad(prod);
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

function calcula_total_linha_cad(prod){
    quantidade = document.getElementById('quantidade_cad_' + prod).value;
    unitario = document.getElementById('vl_unit_cad_' + prod).value;

    if(quantidade != "" && unitario != ""){
        quantidade = parseInt(quantidade);
        unitario = unitario.replaceAll('.','');
        unitario = parseFloat(unitario.replaceAll(',','.'));

        total = quantidade * unitario;
        total = total.toFixed(2);
        total = total.replace('.',',');

        document.getElementById('vl_total_cad_' + prod).value = total;
    }
    else{
        document.getElementById('vl_total_cad_' + prod).value = '';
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

    document.getElementById('vl_lavagem').value = somatorio;
    calcula_total_pagamento();
}

function excluir_produto_cad(prod){
    document.getElementById('linha_produto_cad_' + prod).remove();
    document.getElementById('produtos_excluir').value = document.getElementById('produtos_excluir').value + "-" + prod;
    calcula_total();
}

function excluir_produto(linha){
    document.getElementById('linha_produto_' + linha).remove();
    calcula_total();
}

document.getElementById('botao_adicionar_produto').addEventListener('click', ()=>{
    contador = parseInt(document.getElementById('contador_produtos').value);
    contador++;
    document.getElementById('contador_produtos').value = contador;
    tr = document.createElement('tr');
    tr.setAttribute('id', 'linha_produto_' + contador);
    tr.innerHTML = `
    <td style="width: 40% !important">
        <select onchange="seta_valor_produto(${contador})" required name="produto_id_${contador}" id="produto_id_${contador}" class="form-control">
            <option data-valor='0,00' value="">Opções</option>
            @foreach($produtos as $produto)
                <option data-valor='{{ valorDbForm($produto->valor_lavagem) }}' value="{{ $produto->id }}">{{ $produto->nome }}</option>
            @endforeach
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

    if(e.target.value == "Sim"){
        vl_desconto.removeAttribute('disabled');
        vl_adicional.removeAttribute('disabled');
        vl_pagamento.removeAttribute('disabled');
        forma_pagamento.removeAttribute('disabled');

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
    }
})

function calcula_total_pagamento(){
    vl_lavagem = document.getElementById('vl_lavagem').value;
    vl_desconto = document.getElementById('vl_desconto').value;
    vl_adicional = document.getElementById('vl_adicional').value;

    vl_lavagem = vl_lavagem.replaceAll('.','');
    vl_lavagem = parseFloat(vl_lavagem.replace(',','.'));

    vl_desconto = vl_desconto.replaceAll('.','');
    vl_desconto = parseFloat(vl_desconto.replace(',','.'));

    vl_adicional = vl_adicional.replaceAll('.','');
    vl_adicional = parseFloat(vl_adicional.replace(',','.'));

    vl_pagamento = vl_lavagem + vl_adicional - vl_desconto;
    vl_pagamento = vl_pagamento.toFixed(2);
    vl_pagamento = vl_pagamento.replace('.',',');

    document.getElementById('vl_pagamento').value = vl_pagamento;
}

</script>
@endsection
