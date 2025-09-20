@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Estoques')

@section('content')
<style>
    /* Cabeçalho da tabela */
    .table thead th {
        background-color: #f8f9fa;
        color: #333;
        font-weight: 600;
        padding: 0.75rem 1.25rem;
        border-bottom: 2px solid #dee2e6;
    }

    /* Corpo da tabela */
    .table tbody td {
        padding: 0.65rem 1.15rem;
        vertical-align: middle;
        border-top: 1px solid #e9ecef;
    }

    /* Card */
    .card {
        border-radius: 0.5rem;
        box-shadow: 0 4px 8px rgb(0 0 0 / 0.05);
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #e9ecef;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 1rem 1.5rem;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }

    /* Botão principal */
    .btn-primary {
        background: linear-gradient(135deg, #6f42c1, #6610f2);
        border: none;
        font-weight: 600;
        padding: 0.4rem 1.1rem;
        box-shadow: 0 4px 8px rgb(102 16 242 / 0.3);
        transition: all 0.3s ease;
        border-radius: 0.35rem;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a379f, #520ecc);
        box-shadow: 0 6px 12px rgb(82 14 204 / 0.45);
    }

    /* Botões de ação */
    .btn-outline-success,
    .btn-outline-secondary,
    .btn-outline-danger {
        color: #6c757d;
        border-color: transparent;
        background-color: transparent;
        padding: 0.3rem 0.6rem;
        font-size: 1rem;
        transition: color 0.3s ease, background-color 0.3s ease;
        border-radius: 0.3rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-outline-success:hover {
        color: #198754;
        background-color: rgba(25, 135, 84, 0.12);
    }

    .btn-outline-secondary:hover {
        color: #6c757d;
        background-color: rgba(108, 117, 125, 0.12);
    }

    .btn-outline-danger:hover {
        color: #dc3545;
        background-color: rgba(220, 53, 69, 0.12);
    }

    /* Ícones dentro dos botões */
    .btn-outline-success i,
    .btn-outline-secondary i,
    .btn-outline-danger i {
        font-size: 1.3rem;
        pointer-events: none;
    }

    /* Espaçamento entre os botões */
    .d-flex.gap-2>* {
        margin-left: 0.3rem;
        margin-right: 0.3rem;
    }

    /* Input filtro */
    #filterInput {
        width: 100%;
        max-width: 350px;
        margin-bottom: 1rem;
        padding: 0.4rem 0.8rem;
        border: 1.5px solid #ced4da;
        border-radius: 0.4rem;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    #filterInput:focus {
        outline: none;
        border-color: #6610f2;
        box-shadow: 0 0 8px rgba(102, 16, 242, 0.25);
    }

    /* Responsividade da tabela */
    @media (max-width: 575.98px) {
        .table-responsive {
            overflow-x: auto;
        }

        .d-flex.gap-2 {
            flex-wrap: wrap;
            gap: 0.4rem;
        }
    }
</style>
@if($message = Session('success'))
<div class="alert alert-success">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
</div>
@endif
<div class="card p-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Estoques</h5>
        <a href="{{ route('stocks.create') }}" class="btn btn-primary btn-sm rounded-sm">
            <i class="fa fa-plus"></i>
            Adicionar Estoque
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="zero_config" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Quantidade de Itens</th>
                        <th>Itens restantes</th>
                        <th>Data da Aquisição</th>
                        <th>Estado</th>
                        <th>Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stocks as $stock)
                    <tr>
                        <td>{{ $stock->id }}</td>
                        <td>{{ $stock->quantity_of_itens }}</td>
                        <td>{{ $stock->remaining_itens }}</td>
                        <td>{{ date('d/m/Y', strtotime($stock->aquisition_date)) }}</td>
                        <td>
                            @if($stock->remaining_itens > $stock->min_itens)
                            <span class="badge badge-success rounded-5">Estável</span>
                            @elseif($stock->remaining_itens == 0)
                            <span class="badge badge-danger rounded-5">Acabou</span>
                            @else
                            <span class="badge badge-warningr rounded-5">Acabando</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('stocks.show', $stock->id) }}" class="btn btn-outline-success btn-sm" title="Visualizar Categoria">
                                    <i class="mdi mdi-eye-outline"></i>
                                </a>
                                <a href="{{ route('stocks.ajustStocks', $stock->id) }}" class="btn btn-outline-secondary btn-sm" title="Editar Categoria">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </a>
                                <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este stock?');">
                                    @method('DELETE')
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir Categoria">
                                        <i class="mdi mdi-delete-outline"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <!-- <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Nome da Categoria</th>
                        <th>Acções</th>
                    </tr>
                </tfoot> -->
            </table>
        </div>
    </div>
</div>
@endsection
