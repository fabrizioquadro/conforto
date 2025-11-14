@extends('layout.sistema')

@section('conteudo')
<div class="card card-border-shadow-danger mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between">
            <h4 class="card-title">
                <i class="menu-icon tf-icons mdi mdi-cash-minus"></i>
                Excluir Conta Pagar
            </h4>
        </div>
        <hr>
        <form action="{{ route('contas_pagar.delete') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="conta_pagar_id" value="{{ $conta->id }}">
            <div class="row mt-2 gy-4">
                <div class="col-md-12">
                    <p>Tem certeza que deseja excluir a conta a  pagar?</p>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-danger me-2">Excluir</button>
            </div>
        </form>
    </div>
</div>

@endsection
