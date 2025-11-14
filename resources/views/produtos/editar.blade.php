@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-format-list-bulleted-type"></i>
                Editar Produto
            </h4>
        </div>
        <hr>
        <form action="{{ route('produtos.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="produto_id" value="{{ $produto->id }}">
            <div class="row gy-4">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="nome" name="nome" value="{{ $produto->nome }}"/>
                        <label for="nome">Nome:</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <textarea class="form-control h-px-100" id="descricao" name="descricao">{{ $produto->descricao }}</textarea>
                        <label for="descricao">Descrição:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="number" id="estoque" name="estoque" value="{{ $produto->estoque }}"/>
                        <label for="estoque">Estoque:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="valor_aluguel_varejo" name="valor_aluguel_varejo" onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ valorDbForm($produto->valor_aluguel_varejo) }}"/>
                        <label for="valor_aluguel_varejo">Valor Aluguel Varejo:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="valor_aluguel_atacado" name="valor_aluguel_atacado" onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ valorDbForm($produto->valor_aluguel_atacado) }}"/>
                        <label for="valor_aluguel_atacado">Valor Aluguel Atacado:</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="text" id="valor_lavagem" name="valor_lavagem" onkeypress="return(MascaraMoeda(this,'.',',',event))" value="{{ valorDbForm($produto->valor_lavagem) }}"/>
                        <label for="valor_lavagem">Valor Lavagem:</label>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Salvar</button>
            </div>
        </form>
    </div>
</div>
@endsection
