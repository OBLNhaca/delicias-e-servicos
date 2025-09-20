@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Detalhes do Stock')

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
    <div class="card-header">
        <div>
            <i class="mdi mdi-warehouse"></i> Detalhes do Estoque
        </div>
        <div>
            <a href="{{ route('stocks.index') }}" class="btn btn-success btn-sm me-2 rounded-1">
                <i class="mdi mdi-arrow-left-bold-circle-outline"></i> Voltar
            </a>
            <a href="{{ route('sales.index') }}" class="btn btn-warning btn-sm rounded-1">
                <i class="mdi mdi-cart-outline"></i> Painel de Vendas
            </a>
        </div>
    </div>

    <div class="card-body" id="historySale">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab">
                    <i class="mdi mdi-clipboard-text-outline"></i> Informações Gerais
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                    <i class="mdi mdi-package-variant-closed"></i> Produtos do Estoque
                </button>
            </li>
        </ul>

        <div class="tab-content mt-3" id="myTabContent">
            <!-- Aba Informações Gerais -->
            <div class="tab-pane fade show active" id="home" role="tabpanel">
                <div class="table-responsive">
                    <table class="table">
                        <tr><td>ID da Estoque</td><td>{{ $stock->id }}</td></tr>
                        <tr><td>Data da Reposição</td><td>{{ $stock->aquisition_date }}</td></tr>
                        <tr>
                            <td>Data do Fim do Estoque</td>
                            <td>
                                @if($stock->stock_end_date == null)
                                    <span class="badge badge-success"><i class="mdi mdi-check-circle-outline"></i> Disponível</span>
                                @else
                                    <span class="badge badge-danger"><i class="mdi mdi-alert-circle-outline"></i> {{ date("d/m/Y", strtotime($stock->stock_end_date)) }}</span>
                                @endif
                            </td>
                        </tr>
                        <tr><td>Quantidade de Itens</td><td>{{ $stock->remaining_itens }}</td></tr>
                        <tr><td>Quantidade Mínima Necessária</td><td>{{ $stock->min_itens }}</td></tr>
                        <tr><td>Itens Restantes</td><td>{{ $stock->quantity_of_itens }}</td></tr>
                        <tr><td>Valor Gasto</td><td>{{ number_format($stock->aquisition_value, 2, ',', '.') }} MZN</td></tr>
                        <tr><td>Lucro Estimado</td><td>{{ number_format($stock->estimated_profit, 2, ',', '.') }} MZN</td></tr>
                        <tr><td>Saldo Actual</td><td>{{ number_format($stock->obtained_value, 2, ',', '.') }} MZN</td></tr>
                    </table>
                </div>
            </div>

            <!-- Aba Produtos -->
            <div class="tab-pane fade" id="profile" role="tabpanel">
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Qtd. Adquirida</th>
                                <th>Qtd. Restante</th>
                                <th>Preço Compra</th>
                                <th>Preço Venda</th>
                                <th>Unidade</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr>
                                <td>{{ $product['id'] }}</td>
                                <td>{{ $product['name'] }}</td>
                                <td>{{ $product['quantity'] }}</td>
                                <td>{{ $product['remaining_quantity'] }}</td>
                                <td>{{ number_format($product['purchase_unitary_price'], 2, ',', '.') }} MZN</td>
                                <td>{{ number_format($product['sale_unitary_price'], 2, ',', '.') }} MZN</td>
                                <td>{{ $product['unity_of_measuring'] }}</td>
                                <td>
                                    <a href="{{ route('stocks.ajustProductsForm', [$product['pivot']['stock_id'], $product['pivot']['product_id']]) }}"
                                       class="btn btn-outline-secondary btn-sm rounded-1 {{ $stock->finished ? 'disabled' : '' }}">
                                        <i class="mdi mdi-pencil-outline"></i> Ajustar
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
