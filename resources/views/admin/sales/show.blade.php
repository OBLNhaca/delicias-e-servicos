@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Detalhes da venda')

@section('content')
<style>
    .card {
        border-radius: 0.8rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, #00A550, #007a3d);
        color: #fff;
        padding: 1.5rem 2rem;
        font-weight: 700;
        font-size: 1.5rem;
        border-bottom: none;
        border-top-left-radius: 0.8rem;
        border-top-right-radius: 0.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-body {
        padding: 2rem;
        background-color: #fff;
    }

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 0.8rem;
        font-size: 1.05rem;
    }

    .table td {
        padding: 0.8rem 1.2rem;
        vertical-align: middle;
        background: #f9f9f9;
        color: #444;
        border-radius: 0.4rem;
    }

    .table tr td:first-child {
        font-weight: 600;
        background: #eaf7ef;
        color: #007a3d;
        width: 35%;
    }

    .table tr td:last-child {
        background: #fff;
    }

    .badge-success {
        background-color: #28a745;
        color: #fff;
        padding: 0.3rem 0.7rem;
        border-radius: 0.4rem;
    }

    .badge-danger {
        background-color: #dc3545;
        color: #fff;
        padding: 0.3rem 0.7rem;
        border-radius: 0.4rem;
    }

    .nav-tabs .nav-link {
        font-weight: 600;
        color: #007a3d;
    }

    .nav-tabs .nav-link.active {
        background-color: #eaf7ef;
        border-color: transparent;
        color: #007a3d;
        border-radius: 0.5rem 0.5rem 0 0;
    }

    .btn-sm {
        font-size: 0.875rem;
    }
</style>
<div class="card p-0">
    <div class="card-header d-flex justify-content-end">
        <a href="{{ route('sales.history') }}" class="btn btn-danger btn-sm me-2 rounded-1">
                <i class="mdi mdi-arrow-left-bold-circle-outline"></i> Voltar
            </a>
        <a href="{{ route('sales.print', [$sale->id, 'yes']) }}" class="btn btn-success btn-sm me-2 rounded-1">
            <i class="mdi mdi-printer"></i>
            Imprimir
        </a>
        <a href="{{ route('sales.index') }}" class="btn btn-warning btn-sm rounded-1">
            <i class="mdi mdi-cart-outline"></i>
            Painel de vendas
        </a>
    </div>
    <div class="card-body" id="historySale">
        <h5 class="card-title">Detalhes da venda</h5>
        <div class="table-responsive">
            <table class="table table-striped">
                <tr>
                    <td>ID da venda</td>
                    <td>{{ $sale->id }}</td>
                </tr>
                <tr>
                    <td>Data da venda</td>
                    <td>{{ $sale->sale_date }}</td>
                </tr>
                <tr>
                    <td>Total de Itens vendidos</td>
                    <td>{{ $sale->quantity_of_pieces }}</td>
                </tr>
                <tr>
                    <td>Sub-Total</td>
                    <td>{{ number_format($sale->value_of_sale, 2, ',', '.') }} MZN</td>
                </tr>
                <tr>
                    <td>IVA</td>
                    <td>{{ number_format($sale->iva, 2, ',', '.') }} MZN</td>
                </tr>
                <tr>
                    <td>Desconto</td>
                    <td>{{ number_format($sale->discount, 2, ',', '.') }} MZN</td>
                </tr>
                <tr>
                    <td>Total</td>
                    <td>{{ number_format($sale->value_of_sale + $sale->iva - $sale->discount, 2, ',', '.') }} MZN</td>
                </tr>
            </table>

            <h4 class="mt-3">Produtos vendidos</h4>

            <table class="table table-striped table-hover mt-3">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Itens vendidas</th>
                        <th>Valor total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->productsSale as $product)
                    <tr>
                        <td>{{ $products[$i]->name }}</td>
                        <td>{{ number_format($products[$i++]->price, 2, ',', '.') }} MZN</td>
                        <td>{{ $product->quantity_of_pieces }}</td>
                        <td>{{ number_format($product->total_value, 2, ',', '.') }} MZN</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection