@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Histórico de vendas')

@section('content')
<style>
    .card {
        border-radius: 0.6rem;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.06);
        border: none;
    }

    .card-header {
        background-color: #fff;
        border-bottom: 1px solid #e0e0e0;
        font-weight: 600;
        font-size: 1.15rem;
        padding: 1rem 1.5rem;
        border-top-left-radius: 0.6rem;
        border-top-right-radius: 0.6rem;
    }

    .table thead th {
        background-color: #f1f3f5;
        color: #495057;
        font-weight: 600;
        padding: 0.75rem 1.25rem;
        border-bottom: 2px solid #dee2e6;
    }

    .table tbody td {
        padding: 0.7rem 1.2rem;
        vertical-align: middle;
        border-top: 1px solid #f1f3f5;
    }

    .btn-sm {
        padding: 0.35rem 0.8rem;
        font-size: 0.875rem;
    }

    .btn-warning {
        color: #fff;
        background-color: #f0ad4e;
        border-color: #f0ad4e;
        font-weight: 500;
    }

    .btn-warning:hover {
        background-color: #ec9c2e;
        border-color: #ec9c2e;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6f42c1, #6610f2);
        border: none;
        font-weight: 500;
        transition: all 0.3s ease;
        color: #fff;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a379f, #520ecc);
    }

    .btn-success {
        background-color: #28a745;
        border: none;
        font-weight: 500;
        color: #fff;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .mdi {
        font-size: 1.1rem;
        vertical-align: middle;
        margin-right: 4px;
    }

    /* Filter Section Styles */
    .filter-section {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-radius: 0.5rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #dee2e6;
    }

    .filter-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .filter-header h6 {
        margin: 0;
        color: #495057;
        font-weight: 600;
        font-size: 1rem;
    }

    .filter-toggle {
        background: none;
        border: none;
        color: #6c757d;
        font-size: 0.875rem;
        cursor: pointer;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        transition: all 0.2s ease;
    }

    .filter-toggle:hover {
        background: #e9ecef;
        color: #495057;
    }

    .filter-content {
        transition: all 0.3s ease;
    }

    .filter-content.collapsed {
        display: none;
    }

    .form-control, .form-select {
        border-radius: 0.375rem;
        border: 1px solid #ced4da;
        padding: 0.5rem 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
    }

    .form-label {
        font-weight: 500;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    /* Stats Cards */
    .stats-row {
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: white;
        border-radius: 0.5rem;
        padding: 1rem;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.06);
        border: 1px solid #e9ecef;
        transition: transform 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }

    .stat-primary { color: #6f42c1; }
    .stat-success { color: #28a745; }
    .stat-info { color: #17a2b8; }
    .stat-warning { color: #ffc107; }

    /* Table Enhancements */
    .status-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-completed {
        background-color: #d4edda;
        color: #155724;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .value-highlight {
        font-weight: 600;
        color: #28a745;
    }

    /* Export Section */
    .export-section {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .btn-outline-success {
        color: #28a745;
        border-color: #28a745;
    }

    .btn-outline-success:hover {
        background-color: #28a745;
        border-color: #28a745;
        color: white;
    }

    .btn-outline-primary {
        color: #6f42c1;
        border-color: #6f42c1;
    }

    .btn-outline-primary:hover {
        background-color: #6f42c1;
        border-color: #6f42c1;
        color: white;
    }

    @media (max-width: 575.98px) {
        .table-responsive {
            overflow-x: auto;
        }

        .filter-section {
            padding: 1rem;
        }

        .export-section {
            flex-direction: column;
            width: 100%;
        }

        .export-section .btn {
            width: 100%;
        }

        .stat-card {
            margin-bottom: 1rem;
        }
    }
</style>

<div class="card p-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="mdi mdi-clipboard-text-outline me-1 text-primary"></i>
            Histórico de Vendas
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('sales.index') }}" class="btn btn-primary btn-sm rounded-sm">
                <i class="mdi mdi-cart-outline"></i>
                Painel de Vendas
            </a>
        </div>
    </div>

    <div class="card-body">
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-header">
                <h6>
                    <i class="mdi mdi-filter-variant"></i>
                    Filtros de Pesquisa
                </h6>
                <button type="button" class="filter-toggle" onclick="toggleFilters()">
                    <i class="mdi mdi-chevron-up" id="filterIcon"></i>
                    <span id="filterText">Ocultar</span>
                </button>
            </div>
            
            <div class="filter-content" id="filterContent">
                <form method="GET" action="{{ route('sales.history') }}" id="filterForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="date_from" class="form-label">Data Inicial</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="date_to" class="form-label">Data Final</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="{{ request('date_to') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="client_name" class="form-label">Nome do Cliente</label>
                            <input type="text" class="form-control" id="client_name" name="client_name" 
                                   placeholder="Digite o nome do cliente" value="{{ request('client_name') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="document_type" class="form-label">Tipo de Documento</label>
                            <select class="form-select" id="document_type" name="document_type">
                                <option value="">Todos</option>
                                <option value="1" {{ request('document_type') == '1' ? 'selected' : '' }}>Cotação</option>
                                <option value="2" {{ request('document_type') == '2' ? 'selected' : '' }}>Recibo</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="min_value" class="form-label">Valor Mínimo (MZN)</label>
                            <input type="number" class="form-control" id="min_value" name="min_value" 
                                   placeholder="0.00" step="0.01" value="{{ request('min_value') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="max_value" class="form-label">Valor Máximo (MZN)</label>
                            <input type="number" class="form-control" id="max_value" name="max_value" 
                                   placeholder="0.00" step="0.01" value="{{ request('max_value') }}">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="payment_method" class="form-label">Método de Pagamento</label>
                            <select class="form-select" id="payment_method" name="payment_method">
                                <option value="">Todos</option>
                                <option value="numerario" {{ request('payment_method') == 'numerario' ? 'selected' : '' }}>Numerário</option>
                                <option value="emola" {{ request('payment_method') == 'emola' ? 'selected' : '' }}>Emola</option>
                                <option value="mpesa" {{ request('payment_method') == 'mpesa' ? 'selected' : '' }}>Mpesa</option>
                                <option value="mkesh" {{ request('payment_method') == 'mkesh' ? 'selected' : '' }}>Mkesh</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="per_page" class="form-label">Itens por Página</label>
                            <select class="form-select" id="per_page" name="per_page">
                                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-magnify"></i>
                            Aplicar Filtros
                        </button>
                        <a href="{{ route('sales.history') }}" class="btn btn-outline-secondary">
                            <i class="mdi mdi-refresh"></i>
                            Limpar Filtros
                        </a>
                        <!-- Funcionalidades de exportação removidas temporariamente -->
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics Row -->
        @php
            $totalSales = $sales->count();
            $totalValue = $sales->sum(function($sale) { 
                return $sale->value_of_sale + $sale->iva; 
            });
            $totalProducts = $sales->sum('quantity_of_pieces');
            $averageValue = $totalSales > 0 ? $totalValue / $totalSales : 0;
        @endphp
        
        <div class="row stats-row">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number stat-primary">{{ number_format($totalSales) }}</div>
                    <div class="stat-label">Total de Vendas</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number stat-success">{{ number_format($totalValue, 2, ',', '.') }}</div>
                    <div class="stat-label">Valor Total (MZN)</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number stat-info">{{ number_format($totalProducts) }}</div>
                    <div class="stat-label">Produtos Vendidos</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-number stat-warning">{{ number_format($averageValue, 2, ',', '.') }}</div>
                    <div class="stat-label">Valor Médio (MZN)</div>
                </div>
            </div>
        </div>

        <!-- Results Info -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted">
                Mostrando {{ $sales->count() }} de {{ $sales->total() ?? $sales->count() }} resultados
            </span>
            @if(request()->hasAny(['date_from', 'date_to', 'client_name', 'document_type', 'min_value', 'max_value', 'payment_method']))
                <span class="badge bg-primary">
                    <i class="mdi mdi-filter-check"></i>
                    Filtros aplicados
                </span>
            @endif
        </div>

        <!-- Sales Table -->
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'id', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" 
                               class="text-decoration-none">
                                <i class="mdi mdi-pound"></i> Venda
                                @if(request('sort') === 'id')
                                    <i class="mdi mdi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'sale_date', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" 
                               class="text-decoration-none">
                                <i class="mdi mdi-calendar-clock"></i> Data
                                @if(request('sort') === 'sale_date')
                                    <i class="mdi mdi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="mdi mdi-account"></i> Cliente</th>
                        <th><i class="mdi mdi-file-document"></i> Tipo</th>
                        <th><i class="mdi mdi-format-list-numbered"></i> Qtd</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'value_of_sale', 'direction' => request('direction') === 'asc' ? 'desc' : 'asc']) }}" 
                               class="text-decoration-none">
                                <i class="mdi mdi-cash-multiple"></i> Valor
                                @if(request('sort') === 'value_of_sale')
                                    <i class="mdi mdi-chevron-{{ request('direction') === 'asc' ? 'up' : 'down' }}"></i>
                                @endif
                            </a>
                        </th>
                        <th><i class="mdi mdi-credit-card"></i> Pagamento</th>
                        <th><i class="mdi mdi-tools"></i> Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr>
                        <td><strong>#{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($sale->client_name)
                                {{ Str::limit($sale->client_name, 20) }}
                            @else
                                <span class="text-muted">Cliente Geral</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge {{ $sale->type_of_document == 2 ? 'status-completed' : 'status-pending' }}">
                                {{ $sale->type_of_document == 1 ? 'Cotação' : 'Recibo' }}
                            </span>
                        </td>
                        <td>{{ $sale->quantity_of_pieces }}</td>
                        <td class="value-highlight">{{ number_format($sale->value_of_sale + $sale->iva, 2, ',', '.') }} MZN</td>
                        <td>
                            <small class="text-muted text-capitalize">
                                {{ ucfirst($sale->payment_method ?? 'N/A') }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('sales.show', $sale->id) }}" 
                                   class="btn btn-secondary btn-sm rounded-sm" 
                                   title="Ver detalhes">
                                    <i class="mdi mdi-eye-outline"></i>
                                </a>
                                <a href="{{ route('sales.print', [$sale->id, 'no']) }}" 
                                   class="btn btn-primary btn-sm rounded-sm"
                                   title="Imprimir recibo">
                                    <i class="mdi mdi-printer-outline"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="mdi mdi-inbox-outline" style="font-size: 3rem; color: #dee2e6;"></i>
                            <p class="text-muted mt-2">Nenhuma venda encontrada com os filtros aplicados.</p>
                            <a href="{{ route('sales.history') }}" class="btn btn-outline-primary btn-sm">
                                Remover Filtros
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($sales, 'links'))
            <div class="d-flex justify-content-center mt-3">
                {{ $sales->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    function toggleFilters() {
        const content = document.getElementById('filterContent');
        const icon = document.getElementById('filterIcon');
        const text = document.getElementById('filterText');
        
        if (content.classList.contains('collapsed')) {
            content.classList.remove('collapsed');
            icon.classList.remove('mdi-chevron-down');
            icon.classList.add('mdi-chevron-up');
            text.textContent = 'Ocultar';
        } else {
            content.classList.add('collapsed');
            icon.classList.remove('mdi-chevron-up');
            icon.classList.add('mdi-chevron-down');
            text.textContent = 'Mostrar';
        }
    }

    // Auto-submit form on select change for better UX
    document.addEventListener('DOMContentLoaded', function() {
        const perPageSelect = document.getElementById('per_page');
        if (perPageSelect) {
            perPageSelect.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        }
    });
</script>

@if (session('showPdf') === 'no')
    @include('admin.sales.printModal')
@endif
@endsection