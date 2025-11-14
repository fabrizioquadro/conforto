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
        <h4 class="card-title">
            <i class="menu-icon tf-icons mdi mdi-cash-minus"></i>
            Relatórios Contas Pagar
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
        <form action="{{ route('relatorios.contas_pagar.gerar') }}" method="post">
            @csrf
            <div class="row mt-3 gy-4">
                <div class="col-md-8">
                    <div class="form-floating form-floating-outline" id="div_cliente">
                        <select class="form-select combobox" id="fornecedor" name="fornecedor">
                            <option value="">Opções</option>
                            @foreach($fornecedores as $linha)
                                <option value="{{ $linha->fornecedor }}">{{ $linha->fornecedor }}</option>
                            @endforeach
                        </select>
                        <label for="fornecedor">Fornecedor:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select" id="st_conta" name="st_conta">
                            <option value="">Opções</option>
                            <option value="Aberta">Aberta</option>
                            <option value="Paga">Paga</option>
                        </select>
                        <label for="st_conta">Situação:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="date" id="dt_inc_vencimento" name="dt_inc_vencimento"/>
                        <label for="dt_inc_vencimento">Vencimento Início:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="date" id="dt_fn_vencimento" name="dt_fn_vencimento"/>
                        <label for="dt_fn_vencimento">Vencimento Final:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="date" id="dt_inc_pagamento" name="dt_inc_pagamento"/>
                        <label for="dt_inc_pagamento">Pagamento Início:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="date" id="dt_fn_pagamento" name="dt_fn_pagamento"/>
                        <label for="dt_fn_pagamento">Pagamento Final:</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Gerar</button>
            </div>
        </form>
    </div>
</div>
<script type="text/javascript">
window.addEventListener('load',()=>{
    $('.combobox').combobox();
});
</script>
@endsection
