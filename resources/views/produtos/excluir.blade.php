@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-danger mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-format-list-bulleted-type"></i>
                Excluir Produto
            </h4>
        </div>
        <hr>
        <form action="{{ route('produtos.delete') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="produto_id" value="{{ $produto->id }}">
            <div class="row gy-4">
                <div class="col-md-12">
                    <p>Tem certeza que deseja excluir o produto {{ $produto->nome }}?</p>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-danger me-2">Excluir</button>
            </div>
        </form>
    </div>
</div>
@endsection
