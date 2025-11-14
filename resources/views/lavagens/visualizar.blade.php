@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-washing-machine"></i>
                Visualizar Lavagem
            </h4>
            <a href="{{ route('lavagens.editar', $lavagem->id) }}" class="btn btn-label-secondary waves-effect">Editar</a>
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
        <div class="card card-border-shadow-primary mb-4">
            <div class="card-body">
                <h5 class="card-title">Cliente</h5>
                <div class="row mt-3 gy-4">
                    <div class="col-md-6 form-group">
                        <label for="">Cliente:</label><br>
                        <b>{{ $lavagem->cliente->nome }}</b>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="">Cpf:</label><br>
                        <b>{{ $lavagem->cliente->cpf }}</b>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="">Email:</label><br>
                        <b>{{ $lavagem->cliente->email }}</b>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="">Telefone:</label><br>
                        <b>{{ $lavagem->cliente->telefone }}</b>
                    </div>
                    <div class="col-md-9 form-group">
                        <label for="">Endereço:</label><br>
                        <b>{{ $lavagem->cliente->endereco }}</b>
                    </div>
                    @if($lavagem->cliente->obs)
                        <div class="col-md-12 form-group">
                            <label for="">Observação:</label><br>
                            <b>{{ $lavagem->cliente->obs }}</b>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="card card-border-shadow-primary mb-4">
            <div class="card-body">
                <h5 class="card-title">Lavagem</h5>
                <div class="row mt-3 gy-4">
                    <div class="col-md-3 form-group">
                        <label for="">Data Lavagem:</label><br>
                        <b>{{ dataDbForm($lavagem->dt_lavagem) }}</b>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="">Situação:</label><br>
                        <b>{{ $lavagem->st_lavagem }}</b>
                    </div>
                    @if($lavagem->obs)
                        <div class="col-md-12 form-group">
                            <label for="">Observação:</label><br>
                            <b>{{ $lavagem->obs }}</b>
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
                            @foreach($lavagem->produtos as $prod)
                                <tr>
                                    <td style="width: 40% !important">{{ $prod->produto->nome }}</td>
                                    <td>{{ $prod->quantidade }}</td>
                                    <td>R$ {{ valorDbForm($prod->vl_unit) }}</td>
                                    <td>R$ {{ valorDbForm($prod->vl_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3"><b>Total Lavagem</b></td>
                                <td><b>R${{ valorDbForm($lavagem->vl_lavagem) }}</b></td>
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
                        <b>{{ $lavagem->st_pagamento }}</b>
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="">Data Pagamento:</label><br>
                        <b>{{ dataDbForm($lavagem->dt_pagamento) }}</b>
                    </div>
                </div>
                @if($lavagem->st_pagamento == 'Sim')
                    <div class="row mt-3 gy-4">
                        <div class="col-md-4 form-group">
                            <label for="">Desconto:</label><br>
                            <b>{{ valorDbForm($lavagem->vl_desconto) }}</b>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="">Adicional:</label><br>
                            <b>{{ valorDbForm($lavagem->vl_adicional) }}</b>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="">Pagamento:</label><br>
                            <b>{{ valorDbForm($lavagem->vl_pagamento) }}</b>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="">Forma Pagamento:</label><br>
                            <b>{{ $lavagem->forma_pagamento }}</b>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
