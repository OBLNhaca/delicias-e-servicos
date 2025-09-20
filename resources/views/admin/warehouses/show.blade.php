@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Detalhes do Ajuste')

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

    .badge-warning {
        background-color: #ffc107;
        color: #212529;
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

    .note-box {
        background: #f8f9fa;
        border-left: 4px solid #007a3d;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-top: 1rem;
    }

    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>

<div class="card p-0">
    <div class="card-header">
        <div>
            <i class="mdi mdi-package-variant-closed"></i> Detalhes do Produto no Armazém
        </div>
        <div>
            <a href="{{ route('warehouses.index') }}" class="btn btn-success btn-sm me-2 rounded-1">
                <i class="mdi mdi-arrow-left-bold-circle-outline"></i> Voltar
            </a>
            @if(!$adjustment->confirmed)
            <a href="{{ route('warehouses.confirm', $adjustment->id) }}" class="btn btn-warning btn-sm rounded-1">
                <i class="mdi mdi-check-circle-outline"></i> Confirmar Ajuste
            </a>
            @endif
        </div>
    </div>

    <div class="card-body" id="adjustmentDetails">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab">
                    <i class="mdi mdi-clipboard-text-outline"></i> Informações do Ajuste
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                    <i class="mdi mdi-package-variant-closed"></i> Produto Ajustado
                </button>
            </li>
        </ul>

        <div class="tab-content mt-3" id="myTabContent">
            <!-- Aba Informações do Ajuste -->
            <div class="tab-pane fade show active" id="home" role="tabpanel">
                <div class="table-responsive">
                    <table class="table">
                        <tr><td>ID do Ajuste</td><td>{{ $adjustment->id }}</td></tr>
                        <tr><td>Data do Ajuste</td><td>{{ $adjustment->created_at->format('d/m/Y H:i') }}</td></tr>
                        <tr><td>Última Atualização</td><td>{{ $adjustment->updated_at->format('d/m/Y H:i') }}</td></tr>
                        <tr>
                            <td>Status</td>
                            <td>
                                <div class="status-indicator">
                                    @if($adjustment->confirmed)
                                        <span class="badge badge-success">
                                            <i class="mdi mdi-check-circle-outline"></i> Confirmado
                                        </span>
                                    @else
                                        <span class="badge badge-warning">
                                            <i class="mdi mdi-clock-outline"></i> Pendente
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr><td>Quantidade Ajustada</td><td>{{ $adjustment->quantity }}</td></tr>
                        <tr>
                            <td>Tipo de Ajuste</td>
                            <td>
                                @if($adjustment->quantity > 0)
                                    <span class="badge badge-success">
                                        <i class="mdi mdi-plus-circle-outline"></i> Entrada (+{{ $adjustment->quantity }})
                                    </span>
                                @else
                                    <span class="badge badge-danger">
                                        <i class="mdi mdi-minus-circle-outline"></i> Saída ({{ $adjustment->quantity }})
                                    </span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

                @if($adjustment->note)
                <div class="note-box">
                    <h6 class="mb-2">
                        <i class="mdi mdi-note-text-outline"></i> Observações
                    </h6>
                    <p class="mb-0">{{ $adjustment->note }}</p>
                </div>
                @endif
            </div>

            <!-- Aba Produto -->
            <div class="tab-pane fade" id="profile" role="tabpanel">
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nome do Produto</th>
                                <th>Código/SKU</th>
                                <th>Preço Unitário</th>
                                <th>Unidade</th>
                                <th>Categoria</th>
                                <th>Estoque Atual</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $adjustment->product->id }}</td>
                                <td>{{ $adjustment->product->name }}</td>
                                <td>{{ $adjustment->product->code ?? 'N/A' }}</td>
                                <td>{{ number_format($adjustment->product->price, 2, ',', '.') }} MZN</td>
                                <td>{{ $adjustment->product->unit ?? 'Unid.' }}</td>
                                <td>{{ $adjustment->product->category ?? 'N/A' }}</td>
                                <td>
                                    @if($adjustment->product->stock_quantity > 0)
                                        <span class="badge badge-success">{{ $adjustment->product->stock_quantity }}</span>
                                    @else
                                        <span class="badge badge-danger">{{ $adjustment->product->stock_quantity }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('products.show', $adjustment->product->id) }}" 
                                       class="btn btn-outline-primary btn-sm rounded-1">
                                        <i class="mdi mdi-eye-outline"></i> Ver Produto
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Resumo do Impacto -->
                <div class="mt-4">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="mdi mdi-calculator"></i> Resumo do Impacto
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h5>Estoque Anterior</h5>
                                        <span class="badge badge-secondary fs-6">
                                            {{ $adjustment->product->stock_quantity - $adjustment->quantity }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h5>Ajuste</h5>
                                        <span class="badge {{ $adjustment->quantity > 0 ? 'badge-success' : 'badge-danger' }} fs-6">
                                            {{ $adjustment->quantity > 0 ? '+' : '' }}{{ $adjustment->quantity }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <h5>Estoque Atual</h5>
                                        <span class="badge badge-primary fs-6">
                                            {{ $adjustment->product->stock_quantity }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection