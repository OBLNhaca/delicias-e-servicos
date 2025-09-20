@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Despesas')

@section('content')
<!-- Link para Material Design Icons -->
<link rel="stylesheet" href="https://cdn.materialdesignicons.com/7.2.96/css/materialdesignicons.min.css">

<style>
    .table thead th {
        background-color: #f8f9fa;
        color: #333;
        font-weight: 600;
        padding: 0.75rem 1.25rem;
        border-bottom: 2px solid #dee2e6;
    }

    .table tbody td {
        padding: 0.65rem 1.15rem;
        vertical-align: middle;
        border-top: 1px solid #e9ecef;
    }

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

    .btn-outline-success i,
    .btn-outline-secondary i,
    .btn-outline-danger i {
        font-size: 1.3rem;
        pointer-events: none;
    }

    .d-flex.gap-2>* {
        margin-left: 0.3rem;
        margin-right: 0.3rem;
    }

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
    </div>
@endif

<div class="card p-0">
    <div class="card-header d-flex justify-content-between">
        <form action="{{ route('expenses.index') }}" method="get">
            <div class="d-flex justify-content-start gap-3">
                <select name="month" id="month" class="form-select">
                    <option value="" disabled selected>-- Mês --</option>
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}">{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                    @endforeach
                </select>

                <input type="number" class="form-control" placeholder="Ano" min="2001" max="{{ date('Y') }}" name="year">

                <button type="submit" class="btn btn-warning form-control text-start d-flex justify-content-start align-items-center">
                    <i class="mdi mdi-magnify me-1"></i>
                    Filtrar
                </button>
            </div>
        </form>

        <a href="{{ route('expenses.create') }}" class="btn btn-warning btn-sm rounded-md d-flex align-items-center">
            <i class="mdi mdi-plus-box me-1"></i>
            Adicionar Despesa
        </a>
    </div>

    <div class="card-body">
        <h5 class="card-title">Despesas</h5>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Despesa</th>
                        <th>Valor do Montante</th>
                        <th>Data do Pagamento</th>
                        <th>Descrição</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                        <tr>
                            <td>{{ $expense->id }}</td>
                            <td>{{ $expense->expense_type }}</td>
                            <td>{{ number_format($expense->value, 2, '.', ',') }} MZN</td>
                            <td>{{ $expense->payment_date }}</td>
                            <td>{{ $expense->description ?? '------' }}</td>
                        </tr>
                    @endforeach

                    @if(!$expenses->count())
                        <tr>
                            <td colspan="5">
                                <h2 class="text-center">Nenhum registo encontrado</h2>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
