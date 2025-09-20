@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Ajustar Estoque')

@section('content')
<style>
    /* Card moderno com sombra suave e bordas arredondadas */
    .card {
        border-radius: 1.25rem;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        border: none;
        overflow: hidden;
        background: #fff;
    }

    .card-header {
        background: #e9f5ec;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #d1e7d6;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    /* Botões com gradiente suave e transição */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-weight: 600;
        padding: 0.5rem 0.9rem;
        font-size: 0.9rem;
        border-radius: 0.6rem;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    .btn-sm {
        font-size: 0.85rem;
        padding: 0.4rem 0.7rem;
    }

    .btn-success {
        background: linear-gradient(135deg, #3ebd4e, #2a8f33);
        color: #fff;
        border: none;
    }
    .btn-success:hover {
        background: linear-gradient(135deg, #34af46, #23792b);
        box-shadow: 0 4px 15px rgba(50, 168, 82, 0.4);
    }

    .btn-warning {
        background: linear-gradient(135deg, #f0a500, #d18e00);
        color: #fff;
        border: none;
    }
    .btn-warning:hover {
        background: linear-gradient(135deg, #d18e00, #b37300);
        box-shadow: 0 4px 15px rgba(240, 165, 0, 0.4);
    }

    .btn-secondary {
        background: #6c757d;
        color: #fff;
        border: none;
    }
    .btn-secondary:hover {
        background: #5a6268;
        box-shadow: 0 4px 15px rgba(108, 117, 125, 0.5);
    }

    /* Botão desabilitado */
    .btn[disabled], .btn.disabled {
        cursor: not-allowed;
        opacity: 0.5;
        box-shadow: none;
    }

    /* Título com ícone maior */
    .card-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #207a3d;
        margin-bottom: 1.8rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        user-select: none;
    }

    /* Ícones principais */
    .mdi {
        font-size: 1.35rem;
    }

    /* Tabela estilizada */
    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 0.5rem;
        font-size: 0.95rem;
    }

    .table thead tr {
        background: transparent;
    }

    .table thead th {
        text-align: center;
        color: #3a3a3a;
        font-weight: 700;
        padding: 0.7rem 1rem;
        user-select: none;
    }

    .table tbody tr {
        background: #f9fdf7;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        border-radius: 0.8rem;
        transition: background-color 0.25s ease;
    }
    .table tbody tr:hover {
        background-color: #e6f0df;
    }

    .table tbody td {
        vertical-align: middle;
        padding: 0.65rem 1rem;
        text-align: center;
        color: #4a4a4a;
        font-weight: 500;
    }

    /* Células com números alinhados à direita */
    .text-right {
        text-align: right;
        padding-right: 1.5rem;
        font-variant-numeric: tabular-nums;
    }

    /* Coluna de ações com botão centralizado */
    .actions-cell {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }
</style>

<div class="card">
    <div class="card-header">
        <a href="{{ route('stocks.index') }}" class="btn btn-success btn-sm rounded-1">
            <i class="mdi mdi-arrow-left-bold-circle-outline"></i> Voltar
        </a>
        <a href="{{ route('sales.index') }}" class="btn btn-warning btn-sm rounded-1">
            <i class="mdi mdi-cart-outline"></i> Painel de Vendas
        </a>
    </div>

    <div class="card-body">
        <h2 class="card-title">
            <i class="mdi mdi-warehouse"></i> Ajuste do Estoque
        </h2>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th><i class="mdi mdi-barcode-scan"></i><br>ID</th>
                        <th><i class="mdi mdi-package-variant"></i><br>Produto</th>
                        <th><i class="mdi mdi-truck-delivery"></i><br>Qtd. Adquirida</th>
                        <th><i class="mdi mdi-package-variant-closed"></i><br>Qtd. Restante</th>
                        <th><i class="mdi mdi-currency-mzn"></i><br>Preço Compra</th>
                        <th><i class="mdi mdi-cash-multiple"></i><br>Preço Venda</th>
                        <th><i class="mdi mdi-scale-balance"></i><br>Unidade</th>
                        <th><i class="mdi mdi-tag-percent"></i><br>Desconto Máx.</th>
                        <th><i class="mdi mdi-pencil-box-outline"></i><br>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td class="text-right">{{ $product['id'] }}</td>
                        <td>{{ $product['name'] }}</td>
                        <td class="text-right">{{ $product['quantity'] }}</td>
                        <td class="text-right">{{ $product['remaining_quantity'] }}</td>
                        <td class="text-right">{{ number_format($product['purchase_unitary_price'], 2, ',', '.') }} MZN</td>
                        <td class="text-right">{{ number_format($product['sale_unitary_price'], 2, ',', '.') }} MZN</td>
                        <td>{{ $product['unity_of_measuring'] }}</td>
                        <td class="text-right">{{ $product['maximium_discount'] }}</td>
                        <td class="actions-cell">
                            <a href="{{ route('stocks.ajustProductsForm', [$product['pivot']['stock_id'], $product['pivot']['product_id']]) }}"
                               class="btn btn-secondary btn-sm rounded-1"
                               title="Ajustar Estoque">
                                <i class="mdi mdi-pencil-box-outline"></i> Ajustar
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
