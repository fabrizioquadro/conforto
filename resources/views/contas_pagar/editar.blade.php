@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-cash-minus"></i>
                Editar Conta Pagar
            </h4>
        </div>
        <hr>
        <form action="{{ route('contas_pagar.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="conta_pagar_id" value="{{ $conta->id }}">
            <div class="row mt-2 gy-4">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="text" id="descricao" name="descricao" value="{{ $conta->descricao }}"/>
                        <label for="descricao">Descrição:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="text" id="fornecedor" name="fornecedor" value="{{ $conta->fornecedor }}"/>
                        <label for="fornecedor">Fornecedor:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="date" id="dt_vencimento" name="dt_vencimento" value="{{ $conta->dt_vencimento }}"/>
                        <label for="dt_vencimento">Vencimento:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="vl_conta" name="vl_conta"  onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ valorDbForm($conta->vl_conta) }}">
                        <label for="vl_conta">Valor:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select required class="form-select" id="st_conta" name="st_conta">
                            <option @if($conta->st_conta == "Aberta") selected @endif value="Aberta">Aberta</option>
                            <option @if($conta->st_conta == "Paga") selected @endif value="Paga">Paga</option>
                        </select>
                        <label for="st_conta">Situação:</label>
                    </div>
                </div>
                @php
                if($conta->st_conta == "Aberta"){
                    $controle = 'disabled';
                }
                else{
                    $controle = 'required';
                }
                @endphp
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input {{$controle}} class="form-control" type="date" id="dt_pagamento" name="dt_pagamento" value="{{ $conta->dt_pagamento }}"/>
                        <label for="dt_pagamento">Data Pagamento:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input {{ $controle }} class="form-control" type="text" id="vl_pagamento" name="vl_pagamento"  onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ valorDbForm($conta->vl_pagamento) }}">
                        <label for="vl_pagamento">Valor Pagamento:</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Salvar</button>
            </div>
        </form>
    </div>
</div>

<script type="text/javascript">
document.getElementById('st_conta').addEventListener('change', (e)=>{
    if(e.target.value == "Aberta"){
        document.getElementById('dt_pagamento').removeAttribute('required');
        document.getElementById('vl_pagamento').removeAttribute('required');
        document.getElementById('dt_pagamento').setAttribute('disabled','disabled');
        document.getElementById('vl_pagamento').setAttribute('disabled','disabled');
    }
    else{
        document.getElementById('dt_pagamento').removeAttribute('disabled');
        document.getElementById('vl_pagamento').removeAttribute('disabled');
        document.getElementById('dt_pagamento').setAttribute('required','required');
        document.getElementById('vl_pagamento').setAttribute('required','required');
    }
})
</script>

@endsection
