@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Painel de vendas')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');
    
    :root {
        /* TMCEL Colors - Suave */
        --tmcel-red: #e53e3e;
        --tmcel-red-light: #fed7d7;
        --tmcel-red-lighter: #fef5f5;
        --tmcel-blue: #3182ce;
        --tmcel-blue-light: #bee3f8;
        --tmcel-blue-lighter: #ebf8ff;
        --tmcel-gray: #4a5568;
        --tmcel-gray-light: #e2e8f0;
        --tmcel-gray-lighter: #f7fafc;
        
        /* Neutral Colors */
        --surface: #ffffff;
        --surface-hover: #fafafa;
        --text-primary: #2d3748;
        --text-secondary: #718096;
        --text-muted: #a0aec0;
        --border-light: #e2e8f0;
        --border-lighter: #f1f5f9;
        
        /* Effects */
        --shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --radius: 8px;
        --radius-sm: 6px;
    }

    * {
        box-sizing: border-box;
    }

    body {
        background: linear-gradient(135deg, var(--tmcel-blue-lighter) 0%, var(--tmcel-gray-lighter) 100%);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-weight: 300;
        color: var(--text-primary);
        line-height: 1.6;
    }

    /* Card Styles - Mais compacto */
    .card {
        border: none;
        border-radius: var(--radius);
        box-shadow: var(--shadow-sm);
        background: var(--surface);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, var(--tmcel-red) 0%, #c53030 100%);
        color: white;
        border: none;
        padding: 1.25rem 1.5rem;
        position: relative;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.375rem;
        font-weight: 500;
        letter-spacing: -0.025em;
    }

    .card-body {
        padding: 1.5rem;
        background: var(--surface);
    }

    /* Alert Styles - Mais compacto */
    .alert {
        border: none;
        border-radius: var(--radius-sm);
        padding: 0.875rem 1.25rem;
        margin-bottom: 1rem;
        box-shadow: var(--shadow-xs);
        font-size: 0.875rem;
        font-weight: 400;
    }

    .alert-success {
        background: var(--tmcel-blue-lighter);
        color: #2b6cb0;
        border-left: 3px solid var(--tmcel-blue);
    }

    .alert-danger {
        background: var(--tmcel-red-lighter);
        color: #c53030;
        border-left: 3px solid var(--tmcel-red);
    }

    /* Form Controls - Mais leves */
    .form-control, .form-select {
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        font-weight: 400;
        transition: all 0.15s ease;
        background: var(--surface);
        color: var(--text-primary);
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--tmcel-blue);
        box-shadow: 0 0 0 2px rgba(49, 130, 206, 0.1);
        outline: none;
    }

    .form-label {
        font-weight: 500;
        color: var(--text-secondary);
        margin-bottom: 0.375rem;
        font-size: 0.8125rem;
        text-transform: none;
        letter-spacing: 0;
    }

    /* Product Search Styles */
    .product-search-container {
        position: relative;
        margin-bottom: 1rem;
    }

    .search-input-wrapper {
        position: relative;
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .search-input {
        flex: 1;
        border: 2px solid var(--tmcel-blue);
        border-radius: var(--radius-sm);
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        font-size: 1rem;
        font-weight: 500;
        background: var(--surface);
        color: var(--text-primary);
        transition: all 0.15s ease;
    }

    .search-input:focus {
        border-color: var(--tmcel-red);
        box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
        outline: none;
    }

    .search-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--tmcel-blue);
        font-size: 1.25rem;
        z-index: 2;
    }

    /* Search Results Dropdown */
    .search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 70px;
        background: white;
        border: 1px solid var(--border-light);
        border-radius: var(--radius-sm);
        box-shadow: var(--shadow-md);
        max-height: 200px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        margin-top: 4px;
    }

    .search-results.show {
        display: block;
    }

    .search-result-item {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid var(--border-lighter);
        cursor: pointer;
        transition: background-color 0.15s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .search-result-item:hover {
        background: var(--surface-hover);
    }

    .search-result-item:last-child {
        border-bottom: none;
    }

    .search-result-info {
        flex: 1;
    }

    .search-result-name {
        font-weight: 500;
        color: var(--text-primary);
        font-size: 0.875rem;
    }

    .search-result-barcode {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .search-result-price {
        font-weight: 600;
        color: var(--tmcel-red);
        font-size: 0.875rem;
    }

    .no-results {
        padding: 1rem;
        text-align: center;
        color: var(--text-muted);
        font-style: italic;
        font-size: 0.875rem;
    }

    /* Barcode Scanner Styles */
    .barcode-container {
        position: relative;
        width: 100%;
    }

    .barcode-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .barcode-input {
        flex: 1;
        border: 2px solid var(--tmcel-blue);
        border-radius: var(--radius-sm);
        padding: 0.75rem 1rem;
        font-size: 1rem;
        font-weight: 500;
        background: var(--surface);
        color: var(--text-primary);
        transition: all 0.15s ease;
    }

    .barcode-input:focus {
        border-color: var(--tmcel-red);
        box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
        outline: none;
    }

    .barcode-icon {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--tmcel-blue);
        font-size: 1.25rem;
        pointer-events: none;
    }

    .scanner-btn {
        background: linear-gradient(135deg, var(--tmcel-blue) 0%, #2c5282 100%);
        color: white;
        border: none;
        border-radius: var(--radius-sm);
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: var(--shadow-xs);
    }

    .scanner-btn:hover {
        background: linear-gradient(135deg, #2c5282 0%, #2a4365 100%);
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    .scanner-status {
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 500;
        margin-left: 0.5rem;
        transition: all 0.15s ease;
    }

    .scanner-status.active {
        background: var(--tmcel-blue-light);
        color: var(--tmcel-blue);
    }

    .scanner-status.inactive {
        background: var(--tmcel-gray-light);
        color: var(--tmcel-gray);
    }

    /* Camera Preview */
    #scanner-container {
        display: none;
        position: relative;
        width: 100%;
        max-width: 400px;
        margin: 1rem auto;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow-md);
    }

    #scanner-container.active {
        display: block;
    }

    #scanner-container video {
        width: 100%;
        height: auto;
    }

    .scanner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .scanner-frame {
        width: 200px;
        height: 100px;
        border: 2px solid var(--tmcel-red);
        border-radius: var(--radius-sm);
        position: relative;
    }

    .scanner-frame::before,
    .scanner-frame::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border: 2px solid white;
    }

    .scanner-frame::before {
        top: -2px;
        left: -2px;
        border-right: none;
        border-bottom: none;
    }

    .scanner-frame::after {
        bottom: -2px;
        right: -2px;
        border-left: none;
        border-top: none;
    }

    /* Enhanced Buttons - Mais compactos */
    .btn {
        border-radius: var(--radius-sm);
        font-weight: 500;
        padding: 0.625rem 1.25rem;
        transition: all 0.15s ease;
        font-size: 0.875rem;
        box-shadow: var(--shadow-xs);
        border: none;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-sm);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--tmcel-blue) 0%, #2c5282 100%);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2c5282 0%, #2a4365 100%);
        color: white;
    }

    .btn-warning {
        background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
        color: white;
    }

    .btn-outline-success,
    .btn-outline-secondary,
    .btn-outline-danger {
        background: transparent;
        border: 1px solid transparent;
        padding: 0.375rem;
        border-radius: var(--radius-sm);
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
    }

    .btn-outline-success {
        color: #38a169;
        background: rgba(56, 161, 105, 0.1);
    }

    .btn-outline-success:hover {
        background: #38a169;
        color: white;
    }

    .btn-outline-danger {
        color: var(--tmcel-red);
        background: rgba(229, 62, 62, 0.1);
    }

    .btn-outline-danger:hover {
        background: var(--tmcel-red);
        color: white;
    }

    /* Sales Summary - Mais compacto */
    .sales-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 0.75rem;
        margin: 1.25rem 0;
        padding: 1rem;
        background: var(--surface-hover);
        border-radius: var(--radius);
        border: 1px dashed var(--border-light);
    }

    .summary-card {
        background: white;
        padding: 0.875rem;
        border-radius: var(--radius-sm);
        text-align: center;
        box-shadow: var(--shadow-xs);
        transition: transform 0.15s ease;
        border: 1px solid var(--border-lighter);
    }

    .summary-card:hover {
        transform: translateY(-1px);
    }

    .summary-label {
        font-size: 0.75rem;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .summary-value {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--tmcel-red);
    }

    /* Enhanced Table - Mais compacto */
    .table-responsive {
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow-xs);
        border: 1px solid var(--border-light);
        background: white;
    }

    .table thead th {
        background: var(--surface-hover);
        color: var(--text-secondary);
        font-weight: 600;
        padding: 0.875rem;
        border: none;
        font-size: 0.8125rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .table tbody td {
        padding: 0.75rem 0.875rem;
        vertical-align: middle;
        border-color: var(--border-lighter);
        background: white;
        font-size: 0.875rem;
    }

    .table tbody tr:hover {
        background: var(--surface-hover);
    }

    .table input[type="number"] {
        border: 1px solid var(--border-light);
        border-radius: 4px;
        padding: 0.375rem;
        text-align: center;
        width: 70px;
        font-size: 0.8125rem;
    }

    .table input[type="number"]:focus {
        border-color: var(--tmcel-blue);
        box-shadow: 0 0 0 1px rgba(49, 130, 206, 0.1);
        outline: none;
    }

    /* Modal Enhancements */
    .modal-content {
        border: none;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
    }

    .modal-header {
        background: linear-gradient(135deg, var(--tmcel-red) 0%, #c53030 100%);
        color: white;
        border: none;
        padding: 1.25rem 1.5rem;
    }

    .modal-title {
        font-weight: 500;
        font-size: 1.25rem;
    }

    .modal-body {
        padding: 1.5rem;
    }

    .modal-footer {
        padding: 1rem 1.5rem;
        background: var(--surface-hover);
        border: none;
    }

    /* Checkbox Enhancement */
    input[type="checkbox"] {
        width: 1rem;
        height: 1rem;
        margin-right: 0.5rem;
        accent-color: var(--tmcel-blue);
    }

    /* Responsive - Mais compacto */
    @media (max-width: 768px) {
        .card-header, .card-body {
            padding: 1rem;
        }

        .sales-summary {
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            padding: 0.75rem;
        }

        .summary-card {
            padding: 0.625rem;
        }

        .summary-value {
            font-size: 1rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
        }

        .barcode-input-wrapper {
            flex-direction: column;
        }

        .scanner-btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.7; }
    }

    .scanner-active {
        animation: pulse 1.5s infinite;
    }

    /* Text colors - Mais suaves */
    .text-danger {
        color: var(--tmcel-red) !important;
        font-weight: 600;
    }

    .text-secondary {
        color: var(--text-secondary) !important;
    }

    /* Form row spacing */
    .row {
        margin-bottom: 0.75rem;
    }

    .row:last-child {
        margin-bottom: 0;
    }

    /* Compact spacing */
    .mb-3 {
        margin-bottom: 1rem !important;
    }

    .mb-4 {
        margin-bottom: 1.25rem !important;
    }
</style>

@if ($message = Session('success'))
<div class="alert alert-success">
    <strong>{{ $message }} Clique {{ session('showPdf') }} <a
            href="{{ route('sales.print', [Session('id'), 'no']) }}" class="text text-danger">aqui</a> para baixar o
        recibo/cotação</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
</div>
@elseif($message = Session('error'))
<div class="alert alert-danger">
    <strong>{{ $message }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
</div>
@endif

@if ($notification != '')
<div class="alert alert-danger">
    <strong>{{ $notification }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
</div>
@endif

@if (isset($productsNotification))
@for ($i = 0; $i < count($productsNotification); $i++)
<div class="alert alert-danger">
    <strong>{{ $productsNotification[$i] }}</strong>
</div>
@endfor
@endif

<div class="card p-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3><i class="mdi mdi-cash-register me-2"></i>Painel de Vendas</h3>
        <div class="header-actions">
            <a href="{{ route('sales.history') }}" class="btn btn-warning btn-sm d-flex align-items-center">
                <i class="mdi mdi-receipt-text-clock me-1"></i>
                Histórico
            </a>
        </div>
    </div>

    <div class="card-body" id="salePanel">
        <div class="row">
            <div class="col-12">
                <!-- Sales Summary -->
                <div class="sales-summary">
                    <div class="summary-card">
                        <div class="summary-label">Sub-Total</div>
                        <div class="summary-value"><span id="subTotalSale">0</span> MZN</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">IVA (16%)</div>
                        <div class="summary-value"><span id="iva">0</span> MZN</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label"><span id="title">Dívida</span></div>
                        <div class="summary-value"><span id="change">0</span> MZN</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">Total</div>
                        <div class="summary-value"><span id="totalSale">0</span> MZN</div>
                    </div>
                </div>
            </div>
            
            <div class="col-12">
                <form method="POST" id="form">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Cliente/Empresa</label>
                            <input type="text" class="form-control" id="client" name="client" placeholder="Nome do cliente" value="{{ old('client') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Endereço</label>
                            <input type="text" class="form-control" id="address" name="address" placeholder="Endereço" value="{{ old('address') }}">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">NUIT</label>
                            <input type="text" class="form-control" id="nuit" name="nuit" placeholder="NUIT" value="{{ old('nuit') }}">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="phone" class="form-label">Telefone</label>
                            <input type="tel"
                                pattern="^(\+?\d{1,3})?[-.\s](\(?\d{1,4}\)?)?[-.\s]?\d{3,4}[-.\s]?\d{4}$"
                                name="phone"
                                class="form-control"
                                placeholder="+258 822 132 639"
                                id="phone"
                                value="{{ old('phone') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pesquisar Produto por Nome</label>
                            <div class="product-search-container">
                                <div class="search-input-wrapper">
                                    <i class="mdi mdi-magnify search-icon"></i>
                                    <input type="text" 
                                           class="search-input" 
                                           id="productSearch" 
                                           placeholder="Digite o nome do produto para pesquisar..."
                                           autocomplete="off">
                                    <div class="search-results" id="searchResults"></div>
                                </div>
                            </div>

                            <label class="form-label mt-2">Adicionar por Código de Barras</label>
                            <div class="barcode-container">
                                <div class="barcode-input-wrapper">
                                    <div style="position: relative; flex: 1;">
                                        <input type="text" 
                                               class="barcode-input" 
                                               id="barcodeInput" 
                                               placeholder="Escaneie ou digite o código de barras..."
                                               autocomplete="off" autofocus>
                                        <i class="mdi mdi-barcode barcode-icon"></i>
                                    </div>
                                    <button type="button" class="scanner-btn" id="toggleScanner">
                                        <i class="mdi mdi-camera"></i>
                                        <span>Scanner</span>
                                    </button>
                                    <span class="scanner-status inactive" id="scannerStatus">Inativo</span>
                                </div>
                                
                                <!-- Camera Preview Container -->
                                <div id="scanner-container">
                                    <div class="scanner-overlay">
                                        <div class="scanner-frame"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="typeOfDocument" class="form-label">Tipo de Documento</label>
                            <select name="type_of_document" class="form-select" id="typeOfDocument">
                                <option value="1" {{ old('type_of_document') == '1' ? 'selected' : '' }}>Cotação</option>
                                <option value="2" {{ old('type_of_document', '2') == '2' ? 'selected' : '' }}>Recibo</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Método de Pagamento</label>
                            <select class="form-select" id="payment-method" name="payment_method">
                                <option value="numerario" {{ old('payment_method') == 'numerario' ? 'selected' : '' }}>Numerário</option>
                                <option value="emola" {{ old('payment_method') == 'emola' ? 'selected' : '' }}>Emola</option>
                                <option value="mpesa" {{ old('payment_method') == 'mpesa' ? 'selected' : '' }}>Mpesa</option>
                                <option value="mkesh" {{ old('payment_method') == 'mkesh' ? 'selected' : '' }}>Mkesh</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="amount" class="form-label">Valor Entregue</label>
                            <input type="number" min="0" name="amount" class="form-control"
                                placeholder="0.00" id="amount" value="{{ old('amount', 0) }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="discount" class="form-label">Desconto</label>
                            <input type="text" name="dscount" class="form-control"
                                placeholder="0.00" id="discount" value="{{ old('dscount', 0) }}" oninput="calculateDiscount()">
                        </div>

                        <div class="col-md-3 mb-3 d-flex align-items-end">
                            <div class="form-check">
                                <input type="checkbox" name="include-iva" id="include-iva" class="form-check-input" {{ old('include-iva') ? 'checked' : '' }}>
                                <label for="include-iva" class="form-check-label">Incluir IVA (16%)</label>
                            </div>
                        </div>
                    </div>

                    <input name="isDebt" type="number" min="0" max="1" id="is-debt" value="{{ old('isDebt', 1) }}" hidden>
                </form>

                <div class="text-center mb-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        id="openConfirmModal" data-bs-target="#confirmModal" onclick="populateModal()">
                        <i class="mdi mdi-content-save-outline me-1"></i>
                        Salvar Vendas
                    </button>
                </div>
                
                <div class="table-responsive" id="productsTab">
                    <table class="table table-sm" id="productsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Produto/Serviço</th>
                                <th>Código de Barras</th>
                                <th>Qtd</th>
                                <th>Preço Unit.</th>
                                <th>Desc.</th>
                                <th>Custo</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dados dos produtos serão inseridos aqui -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmação -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="confirmModalLabel">
                    <i class="mdi mdi-check-circle me-2"></i>Confirmar Venda
                </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="sales-summary mb-3">
                    <div class="summary-card">
                        <div class="summary-label">Documento</div>
                        <div class="summary-value" id="confirmDocument">Recibo</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">Subtotal</div>
                        <div class="summary-value"><span id="confirmSubTotalSale">0</span> MZN</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">IVA</div>
                        <div class="summary-value"><span id="confirmIva">0</span> MZN</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">Desconto</div>
                        <div class="summary-value"><span id="confirmDiscount">0</span> MZN</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label"><span class="title confirm">Trocos</span></div>
                        <div class="summary-value"><span id="confirmTotalChange">0</span> MZN</div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-label">Total</div>
                        <div class="summary-value"><span id="confirmTotalSale">0</span> MZN</div>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-sm" id="confirmProductsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Produto</th>
                                <th>Código</th>
                                <th>Qtd</th>
                                <th>Preço Unit.</th>
                                <th>Desc. </th>
                                <th>Custo</th>
                                <th>Montante</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Aparecem a lista dos produtos selecionados -->
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="7">Cliente</th>
                                <th id="clientName" style="text-transform: uppercase;"></th>
                            </tr>
                            <tr>
                                <th colspan="7">Morada</th>
                                <th id="confirmAddress" style="text-transform: uppercase;"></th>
                            </tr>
                            <tr>
                                <th colspan="7">NUIT</th>
                                <th id="confirmNuit" style="text-transform: uppercase;"></th>
                            </tr>
                            <tr>
                                <th colspan="7">Telefone</th>
                                <th id="confirmPhone" style="text-transform: uppercase;"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="mdi mdi-close me-1"></i>Cancelar
                </button>
                <button type="button" class="btn btn-primary" id="confirmSave">
                    <i class="mdi mdi-check me-1"></i>Confirmar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Include Quagga.js for barcode scanning -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>

<script>
    // Enhanced Barcode Scanner with Product Search
    class BarcodeScanner {
        constructor() {
            this.isScanning = false;
            this.scanner = null;
            this.searchTimeout = null;
            this.init();
        }
        
        init() {
            // Initialize barcode functionality
            this.initBarcodeScanner();
            // Initialize product search functionality
            this.initProductSearch();
        }

        initBarcodeScanner() {
            const barcodeInput = document.getElementById('barcodeInput');
            const toggleBtn = document.getElementById('toggleScanner');
            
            // Manual barcode input handling
            barcodeInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const barcode = barcodeInput.value.trim();
                    if (barcode) {
                        this.processBarcode(barcode);
                        barcodeInput.value = '';
                    }
                }
            });
            
            // Scanner toggle button
            toggleBtn.addEventListener('click', () => {
                if (this.isScanning) {
                    this.stopScanner();
                } else {
                    this.startScanner();
                }
            });
        }

        initProductSearch() {
            const productSearchInput = document.getElementById('productSearch');
            const searchResults = document.getElementById('searchResults');

            // Product search input handling
            productSearchInput.addEventListener('input', (e) => {
                const query = e.target.value.trim();
                
                if (this.searchTimeout) {
                    clearTimeout(this.searchTimeout);
                }
                
                if (query.length >= 2) {
                    this.searchTimeout = setTimeout(() => {
                        this.searchProducts(query);
                    }, 300);
                } else {
                    this.hideSearchResults();
                }
            });

            // Hide search results when clicking outside
            document.addEventListener('click', (e) => {
                if (!productSearchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    this.hideSearchResults();
                }
            });

            // Show results on focus if there's content
            productSearchInput.addEventListener('focus', () => {
                if (productSearchInput.value.trim().length >= 2) {
                    this.searchProducts(productSearchInput.value.trim());
                }
            });
        }

        async searchProducts(query) {
            try {
                const response = await fetch(`/produtos/search?q=${encodeURIComponent(query)}`);
                
                if (response.ok) {
                    const products = await response.json();
                    this.displaySearchResults(products);
                } else {
                    this.displayNoResults();
                }
            } catch (error) {
                console.error('Erro ao buscar produtos:', error);
                this.displayNoResults();
            }
        }

        displaySearchResults(products) {
            const searchResults = document.getElementById('searchResults');
            
            if (products && products.length > 0) {
                searchResults.innerHTML = '';
                
                products.forEach(product => {
                    const resultItem = document.createElement('div');
                    resultItem.className = 'search-result-item';
                    resultItem.innerHTML = `
                        <div class="search-result-info">
                            <div class="search-result-name">${product.name}</div>
                            <div class="search-result-barcode">${product.barcode || 'Sem código'}</div>
                        </div>
                        <div class="search-result-price">${parseFloat(product.price).toFixed(2)} MZN</div>
                    `;
                    
                    resultItem.addEventListener('click', () => {
                        this.addProductToTable(product);
                        document.getElementById('productSearch').value = '';
                        this.hideSearchResults();
                    });
                    
                    searchResults.appendChild(resultItem);
                });
                
                this.showSearchResults();
            } else {
                this.displayNoResults();
            }
        }

        displayNoResults() {
            const searchResults = document.getElementById('searchResults');
            searchResults.innerHTML = '<div class="no-results">Nenhum produto encontrado</div>';
            this.showSearchResults();
        }

        showSearchResults() {
            document.getElementById('searchResults').classList.add('show');
        }

        hideSearchResults() {
            document.getElementById('searchResults').classList.remove('show');
        }
        
        async startScanner() {
            const scannerContainer = document.getElementById('scanner-container');
            const statusIndicator = document.getElementById('scannerStatus');
            const toggleBtn = document.getElementById('toggleScanner');
            
            try {
                scannerContainer.classList.add('active');
                statusIndicator.textContent = 'Ativo';
                statusIndicator.className = 'scanner-status active';
                toggleBtn.innerHTML = '<i class="mdi mdi-stop"></i><span>Parar</span>';
                toggleBtn.classList.add('scanner-active');
                
                await this.initQuagga();
                this.isScanning = true;
                
            } catch (error) {
                console.error('Erro ao iniciar scanner:', error);
                alert('Erro ao acessar a câmera. Verifique as permissões.');
                this.stopScanner();
            }
        }
        
        stopScanner() {
            const scannerContainer = document.getElementById('scanner-container');
            const statusIndicator = document.getElementById('scannerStatus');
            const toggleBtn = document.getElementById('toggleScanner');
            
            if (this.scanner) {
                Quagga.stop();
                this.scanner = null;
            }
            
            scannerContainer.classList.remove('active');
            statusIndicator.textContent = 'Inativo';
            statusIndicator.className = 'scanner-status inactive';
            toggleBtn.innerHTML = '<i class="mdi mdi-camera"></i><span>Scanner</span>';
            toggleBtn.classList.remove('scanner-active');
            this.isScanning = false;
        }
        
        initQuagga() {
            return new Promise((resolve, reject) => {
                Quagga.init({
                    inputStream: {
                        name: "Live",
                        type: "LiveStream",
                        target: document.querySelector('#scanner-container'),
                        constraints: {
                            width: 400,
                            height: 300,
                            facingMode: "environment"
                        }
                    },
                    locator: {
                        patchSize: "medium",
                        halfSample: true
                    },
                    numOfWorkers: 2,
                    decoder: {
                        readers: [
                            "code_128_reader",
                            "ean_reader", 
                            "ean_8_reader",
                            "code_39_reader",
                            "code_39_vin_reader",
                            "codabar_reader",
                            "upc_reader",
                            "upc_e_reader",
                            "i2of5_reader"
                        ]
                    },
                    locate: true
                }, (err) => {
                    if (err) {
                        reject(err);
                        return;
                    }
                    
                    Quagga.start();
                    resolve();
                });
                
                // Handle barcode detection
                Quagga.onDetected((data) => {
                    const barcode = data.codeResult.code;
                    this.processBarcode(barcode);
                    this.stopScanner();
                });
            });
        }
        
        async processBarcode(barcode) {
            const barcodeInput = document.getElementById('barcodeInput');
            barcodeInput.value = barcode;
            
            try {
                // Fetch product by barcode
                const response = await fetch(`/produtos/barcode/${barcode}`);
                
                if (response.ok) {
                    const product = await response.json();
                    this.addProductToTable(product);
                } else {
                    alert(`Produto com código de barras "${barcode}" não encontrado.`);
                }
            } catch (error) {
                console.error('Erro ao buscar produto:', error);
                alert('Erro ao processar código de barras. Tente novamente.');
            }
        }
        
        addProductToTable(product) {
            const tbody = document.getElementById("productsTable").getElementsByTagName("tbody")[0];
            const productId = product.id;
            
            // Check if product already exists
            if (document.getElementById(`product-row-${productId}`)) {
                const existingQty = document.getElementById(`quantity-${productId}`);
                existingQty.value = parseInt(existingQty.value) + 1;
                calculate(productId);
                return;
            }
            
            // Create new row
            const row = tbody.insertRow();
            row.id = `product-row-${productId}`;
            row.classList.add('product-row');

            row.innerHTML = `
                <td>${product.id}</td>
                <td>${product.name}</td>
                <td>${product.barcode || 'N/A'}</td>
                <td>
                    <input type="number" id="quantity-${product.id}" min="0" class="form-control form-control-sm" value="1" oninput="calculate(${product.id}); checkQuantity()">
                </td>
                <td id="price-${product.id}">${parseFloat(product.price).toFixed(2)}</td>
                <td>
                    <input type="number" id="discount-${product.id}" min="0" class="form-control form-control-sm" value="0" oninput="calculate(${product.id}); checkDiscountValue(${product.id}, this.value)">
                </td>
                <td class="cost" id="cost-${product.id}">${parseFloat(product.price).toFixed(2)}</td>
                <td>
                    <button onclick="removeRow(${product.id})" class="btn btn-outline-danger btn-sm">
                        <span class="mdi mdi-delete-outline"></span>
                    </button>
                </td>
            `;

            calculate(product.id);
            changeToDebtTitle(0, "span#title");
        }
    }

    // Initialize barcode scanner when page loads
    document.addEventListener('DOMContentLoaded', function() {
        new BarcodeScanner();
    });

    // ORIGINAL SCRIPTS MAINTAINED
    let includeIva = document.getElementById('include-iva').checked;

    function checkQuantity() {
        const checkValue = Number(document.getElementById("amount").value) - Number(document.getElementById("totalSale").textContent);
        if (checkValue < 0) {
            document.querySelector("span#title").textContent = 'Dívida';
            document.querySelector('#is-debt').value = 1;
        } else if (checkValue >= 0) {
            document.querySelector("span#title").textContent = 'Trocos';
            document.querySelector('#is-debt').value = 0;
        }
        calculateTotalSale();
    }

    document.getElementById('include-iva').addEventListener('change', () => {
        if (!document.getElementById('include-iva').checked) {
            calculateTotalSale()
        } else {
            calculateTotalSale()
        }
        includeIva = document.getElementById('include-iva').checked;
    })

    document.getElementById("amount").addEventListener("keyup", () => {
        let total = Number(document.getElementById("totalSale").textContent);
        let amount = Number(document.getElementById("amount").value)
        let change = amount - total;

        document.getElementById("change").textContent = change.toFixed(2);
        changeToDebtTitle(change, "span#title");
    })

    function checkDiscountValue(productId, value) {
        fetch(`/desconto/maximo/${productId}`)
            .then(response => response.json())
            .then(product => {
                const maxDiscount = product[0].maximium_discount;
                const confirmButton = document.getElementById("openConfirmModal");
                if (value > maxDiscount) {
                    alert(`O desconto máximo para ${product[1]} é de ${maxDiscount}.`);
                    confirmButton.removeAttribute('data-bs-toggle');
                    confirmButton.removeAttribute('data-bs-target');
                    confirmButton.removeAttribute('onclick');
                    return;
                } else {
                    confirmButton.setAttribute('data-bs-toggle', 'modal');
                    confirmButton.setAttribute('data-bs-target', '#confirmModal');
                    confirmButton.setAttribute('onclick', 'populateModal()')
                }
            });
    }

    function changeToDebtTitle(change, selector) {
        if (change < 0) {
            document.querySelector(selector).textContent = 'Dívida';
            document.querySelector('#is-debt').value = 1;
        } else if (change >= 0) {
            document.querySelector(selector).textContent = 'Trocos';
            document.querySelector('#is-debt').value = 0;
        }
        calculateTotalSale()
    }

    function calculate(id) {
        const quantity = Number(document.querySelector(`#quantity-${id}`).value);
        const price = parseFloat(document.querySelector(`#price-${id}`).textContent);
        const cost = document.querySelector(`#cost-${id}`);
        const discount = Number(document.querySelector(`#discount-${id}`).value);
        // const discount = discountPercent;

        cost.textContent = ((quantity * price) - discount).toFixed(2);

        calculateTotalSale();
    }

    function removeRow(productId) {
        const row = document.getElementById(`product-row-${productId}`);
        row.parentNode.removeChild(row);
        calculateTotalSale();
    }

    function calculateTotalSale() {
        let subTotal = 0;
        let iva = 0;
        document.getElementById('include-iva').checked == true ? iva = 0.16 : 0.0;
        let total = 0;
        let change = 0;

        document.querySelectorAll("tr .cost").forEach(costCell => {
            subTotal += parseFloat(costCell.textContent);
        });

        document.getElementById("subTotalSale").textContent = subTotal.toFixed(2);
        document.getElementById("iva").textContent = (subTotal * iva).toFixed(2);
        total = subTotal + (subTotal * iva);
        document.getElementById("totalSale").textContent = total.toFixed(2);
        change = document.getElementById("amount").value - total;
        document.getElementById("change").textContent = (change < 0 ? (change * -1) : change).toFixed(2);
    }

    function calculateDiscount() {
        let discount = parseFloat(document.getElementById("discount").value) || 0;
        let originalSubTotal = 0;

        document.querySelectorAll("tr .cost").forEach(costCell => {
            originalSubTotal += parseFloat(costCell.textContent);
        });

        let discountedSubTotal = originalSubTotal - discount;
        document.getElementById("subTotalSale").textContent = discountedSubTotal.toFixed(2);

        let iva = 0;
        document.getElementById('include-iva').checked == true ? iva = 0.16 : 0.0;
        let total = discountedSubTotal + (discountedSubTotal * iva);
        document.getElementById("totalSale").textContent = total.toFixed(2);
    }

    function populateModal() {
        const tbody = document.getElementById("confirmProductsTable").getElementsByTagName("tbody")[0];
        tbody.innerHTML = '';

        let subTotal = 0;
        let iva = 0;
        document.getElementById('include-iva').checked == true ? iva = 0.16 : 0.0;
        let discount = 0.00;

        document.getElementById("clientName").innerHTML = document.getElementById("client").value;
        document.getElementById("confirmAddress").innerHTML = document.getElementById("address").value;
        document.getElementById("confirmNuit").innerHTML = document.getElementById("nuit").value;
        document.getElementById("confirmPhone").innerHTML = document.getElementById("phone").value;
        if (document.getElementById("typeOfDocument").value == 1) {
            document.getElementById("confirmDocument").innerHTML = "Cotação";
        } else if (document.getElementById("typeOfDocument").value == 2) {
            document.getElementById("confirmDocument").innerHTML = "Recibo";
        } else {
            document.getElementById("confirmDocument").innerHTML = "Cotação";
        }

        let totalDiscount = Number(0);
        document.querySelectorAll("tr.product-row").forEach(row => {
            const id = row.querySelector("td:first-child").textContent;
            const name = row.querySelector("td:nth-child(2)").textContent;
            const barcode = row.querySelector("td:nth-child(3)").textContent;
            const quantity = row.querySelectorAll("input[type=number]")[0].value;
            const price = row.querySelector("td:nth-child(5)").textContent;
            const discount = row.querySelectorAll("input[type=number]")[1].value;
            const cost = row.querySelector("td:nth-child(7)").textContent;
            const amount = document.getElementById("amount").value;

            totalDiscount += Number(discount);

            const newRow = tbody.insertRow();
            newRow.innerHTML = `
                <td>${id}</td>
                <td>${name}</td>
                <td>${barcode}</td>
                <td>${quantity}</td>
                <td>${price}</td>
                <td>${discount}</td>
                <td>${cost}</td>
                <td>${amount}</td>
            `;

            subTotal += parseFloat(cost);
        });

        let discountedSubTotal = subTotal - discount;
        let ivaAmount = discountedSubTotal * iva;
        let total = discountedSubTotal + ivaAmount;
        let change = document.getElementById("amount").value - total;

        const confirmCangeText = document.querySelector("span.title.confirm")
        if (change < 0) {
            confirmCangeText.textContent = 'Dívida';
            document.querySelector('#is-debt').value = 1;
        } else if (change >= 0) {
            confirmCangeText.textContent = 'Trocos';
            document.querySelector('#is-debt').value = 0;
        }

        document.getElementById("confirmSubTotalSale").textContent = subTotal.toFixed(2);
        document.getElementById("confirmIva").textContent = ivaAmount.toFixed(2);
        document.getElementById("confirmDiscount").textContent = discount.toFixed(2);
        document.getElementById("confirmTotalChange").textContent = ((change < 0) ? (change * -1) : change).toFixed(2);
        document.getElementById("confirmTotalSale").textContent = total.toFixed(2);
    }

    document.getElementById("confirmSave").addEventListener("click", () => {
        const iva = document.getElementById("confirmIva").textContent;
        const discount = document.getElementById("confirmDiscount").textContent;
        const client = document.getElementById("clientName").textContent;
        const address = document.getElementById("confirmAddress").textContent;
        const nuit = document.getElementById("confirmNuit").textContent;
        const phone = document.getElementById("confirmPhone").textContent;
        const debt = Number(document.getElementById("confirmTotalChange").textContent);
        const docuement = document.getElementById("confirmDocument").textContent == "Recibo" ? 2 : 1;

        const products = [iva, discount, client, address, nuit, docuement, debt, phone];

        document.querySelectorAll("tr.product-row").forEach(row => {
            const id = row.querySelector("td:first-child").textContent;
            const quantity = row.querySelector("input[type=number]").value;
            const percentual_discount = row.querySelectorAll("input[type=number]")[1].value;
            const price = row.querySelector("td:nth-child(7)").textContent;
            products.push({
                id,
                quantity,
                price,
                percentual_discount
            });
        });

        const form = document.getElementById("form");
        const input = document.createElement("input");
        input.type = "hidden";
        input.name = "productsData";
        input.value = JSON.stringify(products);
        form.appendChild(input);

        form.action = "{{ route('sales.store') }}";
        form.method = "POST";
        form.submit();
    });
</script>

@if (session('showPdf') === 'no')
@include('admin.sales.printModal')
@endif
@endsection 