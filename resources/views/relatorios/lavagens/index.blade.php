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
            <i class="menu-icon tf-icons mdi mdi-washing-machine"></i>
            Relatórios Lavagens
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
        <form action="{{ route('relatorios.lavagens.gerar') }}" method="post">
            @csrf
            <div class="row mt-3 gy-4">
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline" id="div_cliente">
                        <select class="form-select combobox" id="cliente_id" name="cliente_id">
                            <option value="">Opções</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                            @endforeach
                        </select>
                        <label for="cliente_id">Cliente:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select" id="st_lavagem" name="st_lavagem">
                            <option value="">Opções</option>
                            <option value="Agendado">Agendado</option>
                            <option value="Entregue">Entregue</option>
                            <option value="Finalizado">Finalizado</option>
                        </select>
                        <label for="st_lavagem">Situação Lavagem:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select" id="st_pagamento" name="st_pagamento">
                            <option value="">Opções</option>
                            <option value="Não">Não</option>
                            <option value="Sim">Sim</option>
                        </select>
                        <label for="st_pagamento">Situação Pagamento:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="date" id="dt_inc_lavagem" name="dt_inc_lavagem"/>
                        <label for="dt_inc_lavagem">Lavagem Início:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="date" id="dt_fn_lavagem" name="dt_fn_lavagem"/>
                        <label for="dt_fn_lavagem">Lavagem Final:</label>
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
