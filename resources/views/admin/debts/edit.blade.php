@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Pagar Dívida')

@section('content')
<style>
    /* Variáveis CSS para consistência */
    :root {
        --primary-color: #6366f1;
        --primary-hover: #4f46e5;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --secondary-color: #6b7280;
        --background-light: #f8fafc;
        --border-color: #e2e8f0;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        --radius-sm: 0.375rem;
        --radius-md: 0.5rem;
        --radius-lg: 0.75rem;
    }

    /* Container principal */
    .page-container {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    /* Header da página */
    .page-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        color: white;
        padding: 1.25rem 1.5rem;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-md);
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        transform: translate(40%, -40%);
    }

    .page-header h1 {
        font-size: 1.375rem;
        font-weight: 600;
        margin: 0;
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .page-header h1 {
        font-size: 1.375rem;
        font-weight: 600;
        margin: 0;
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .page-header-icon {
        font-size: 1.5rem;
        opacity: 0.9;
    }

    .page-header p {
        margin: 0.25rem 0 0 0;
        opacity: 0.85;
        font-size: 0.875rem;
        position: relative;
        z-index: 1;
    }

    /* Alerts modernos */
    .alert-modern {
        padding: 1rem 1.25rem;
        border-radius: var(--radius-md);
        margin-bottom: 1.5rem;
        border: none;
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .alert-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .alert-danger {
        background: linear-gradient(135deg, #fecaca, #fca5a5);
        color: #991b1b;
    }

    .alert-modern::before {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-weight: bold;
        font-size: 1.125rem;
    }

    .alert-success::before {
        content: '\F0134'; /* mdi-check */
        color: var(--success-color);
        font-family: 'Material Design Icons';
    }

    .alert-danger::before {
        content: '\F0026'; /* mdi-alert */
        color: var(--danger-color);
        font-family: 'Material Design Icons';
    }

    .alert-modern strong {
        margin-left: 1.5rem;
        font-weight: 600;
    }

    /* Card principal */
    .form-card {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
        animation: fadeInUp 0.6s ease-out;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .card-header-modern h4 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-header-modern h4 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-header-icon {
        font-size: 1.25rem;
        color: var(--primary-color);
    }

    /* Form styling */
    .form-body {
        padding: 1.5rem;
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-title::before {
        width: 4px;
        height: 20px;
        background: var(--primary-color);
        content: '';
        border-radius: var(--radius-sm);
    }

    /* Form groups */
    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-secondary);
        margin-bottom: 0.375rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .form-control-modern {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        transition: all 0.2s ease;
        background: white;
        color: var(--text-primary);
    }

    .form-control-modern:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.1);
    }

    .form-control-modern:read-only {
        background: var(--background-light);
        color: var(--text-secondary);
        cursor: not-allowed;
    }

    .form-control-modern.is-invalid {
        border-color: var(--danger-color);
        box-shadow: 0 0 0 2px rgba(239, 68, 68, 0.1);
    }

    /* Textarea específico */
    .textarea-modern {
        resize: vertical;
        min-height: 100px;
        font-family: inherit;
    }

    /* Input especial para pagamento */
    .payment-input {
        background: linear-gradient(135deg, #f0f4ff, #e0e8ff);
        border: 2px solid var(--primary-color);
        font-weight: 600;
        font-size: 1rem;
    }

    .payment-input:focus {
        background: white;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* Error messages */
    .error-message {
        color: var(--danger-color);
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .error-message::before {
        content: '\F0026'; /* mdi-alert */
        font-size: 0.875rem;
        font-family: 'Material Design Icons';
    }

    /* Summary section */
    .summary-section {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        padding: 1.25rem;
        border-radius: var(--radius-md);
        border: 1px solid var(--border-color);
        margin: 1.5rem 0;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        font-size: 0.875rem;
    }

    .summary-row:last-child {
        border-top: 1px solid var(--border-color);
        margin-top: 0.5rem;
        padding-top: 0.75rem;
        font-weight: 600;
        font-size: 1rem;
    }

    .summary-label {
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .summary-value {
        font-weight: 600;
        color: var(--text-primary);
    }

    .debt-value {
        color: var(--danger-color);
    }

    .change-value {
        color: var(--success-color);
    }

    /* Status indicators */
    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .status-debt {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .status-change {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    /* Submit button */
    .submit-button {
        width: 100%;
        padding: 0.875rem 1.5rem;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        color: white;
        border: none;
        border-radius: var(--radius-md);
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(99, 102, 241, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
    }

    .submit-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.4s;
    }

    .submit-button:hover::before {
        left: 100%;
    }

    .submit-button:hover {
        background: linear-gradient(135deg, var(--primary-hover), #3730a3);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(99, 102, 241, 0.35);
    }

    .submit-button:active {
        transform: translateY(0);
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .page-container {
            padding: 1rem;
        }

        .page-header {
            padding: 1rem;
        }

        .page-header h1 {
            font-size: 1.25rem;
        }

        .form-body {
            padding: 1rem;
        }

        .summary-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }

        .summary-row:last-child {
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
    }

    /* Animações */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-group {
        animation: fadeInUp 0.4s ease-out backwards;
    }

    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.15s; }
    .form-group:nth-child(3) { animation-delay: 0.2s; }
    .form-group:nth-child(4) { animation-delay: 0.25s; }
    .form-group:nth-child(5) { animation-delay: 0.3s; }
    .form-group:nth-child(6) { animation-delay: 0.35s; }

    /* Pulse animation for payment input */
    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.1); }
        50% { box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2); }
    }

    .payment-input:focus {
        animation: pulse 2s infinite;
    }
</style>

<div class="page-container">
    <!-- Header da página -->
    <div class="page-header">
        <h1>
            <i class="mdi mdi-credit-card-outline page-header-icon"></i>
            Pagamento de Dívida
        </h1>
        <p>Processe o pagamento e calcule trocos automaticamente</p>
    </div>

    <!-- Alerts -->
    @if($message = Session('success'))
    <div class="alert-modern alert-success">
        <strong>{{ $message }}</strong>
    </div>
    @elseif ($message = Session('error'))
    <div class="alert-modern alert-danger">
        <strong>{{ $message }}</strong>
    </div>
    @endif

    <!-- Card principal -->
    <div class="form-card">
        <div class="card-header-modern">
            <h4>
                <i class="mdi mdi-file-document-edit-outline card-header-icon"></i>
                Detalhes da Dívida
            </h4>
        </div>

        <div class="form-body">
            <form id="paymentForm" method="POST" action="{{ route('debts.update', $debt->id) }}">
                @method('PUT')
                @csrf
                
                @php
                    $product_name = '';
                    foreach ($product_names as $p_name) {
                        $product_name .= $p_name . ', ';
                    }
                    $product_name = rtrim($product_name, ', ');
                @endphp

                <!-- Seção: Informações do Cliente -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="mdi mdi-account-outline" style="margin-left: 0.5rem;"></i>
                        Informações do Cliente
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="productName">Nome do Produto</label>
                                <input type="text" 
                                       class="form-control-modern @error('productName') is-invalid @enderror" 
                                       id="productName" 
                                       name="productName" 
                                       value="{{ $product_name ?: 'Não especificado' }}" 
                                       readonly>
                                @error('name')
                                <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="clientName">Nome do Cliente</label>
                                <input type="text" 
                                       class="form-control-modern @error('clientName') is-invalid @enderror" 
                                       id="clientName" 
                                       name="enterprise-name" 
                                       value="{{ $enterpriseName }}" 
                                       readonly>
                                @error('clientName')
                                <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="clientPhone">Telefone</label>
                                <input type="text" 
                                       class="form-control-modern @error('clientPhone') is-invalid @enderror" 
                                       id="clientPhone" 
                                       name="enterprise-phone" 
                                       value="{{ $enterprisePhone }}" 
                                       readonly>
                                @error('clientPhone')
                                <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Seção: Detalhes da Dívida -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="mdi mdi-currency-usd" style="margin-left: 0.5rem;"></i>
                        Detalhes da Dívida
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="value">Valor da Dívida</label>
                                <input type="number" 
                                       class="form-control-modern @error('value') is-invalid @enderror" 
                                       id="value" 
                                       name="value" 
                                       value="{{ $debt->value }}" 
                                       readonly>
                                @error('value')
                                <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="quantity">Quantidade de Produtos</label>
                                <input type="number" 
                                       class="form-control-modern @error('quantity') is-invalid @enderror" 
                                       id="quantity" 
                                       name="quantity" 
                                       value="{{ $quantity }}" 
                                       readonly>
                                @error('quantity')
                                <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="amount">
                                    <i class="mdi mdi-cash-multiple"></i> Valor a Pagar
                                </label>
                                <input type="number" 
                                       step="0.01" 
                                       class="form-control-modern payment-input @error('amount') is-invalid @enderror" 
                                       id="amount" 
                                       name="amount" 
                                       placeholder="Digite o valor recebido..." 
                                       value="{{ $debt->value }}" 
                                       min="0.01"
                                       required>
                                @error('amount')
                                <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Seção: Observações -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="mdi mdi-note-text-outline" style="margin-left: 0.5rem;"></i>
                        Observações
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="description">Descrição (Opcional)</label>
                        <textarea name="description" 
                                  id="description" 
                                  class="form-control-modern textarea-modern" 
                                  placeholder="Adicione observações sobre este pagamento..."
                                  rows="4">{{ $description }}</textarea>
                        @error('description')
                        <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Resumo de Cálculos -->
                <div class="summary-section">
                    <div class="summary-row">
                        <span class="summary-label">
                            <span id="context-title">Situação</span>:
                        </span>
                        <span class="summary-value">
                            <span id="result-value" class="debt-value">0,00</span> MZN
                        </span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Valor da Dívida:</span>
                        <span class="summary-value" id="totalSale">{{ number_format($debt->value, 2, ',', '.') }} MZN</span>
                    </div>
                </div>

                <!-- Campo oculto para cálculos -->
                <input type="number" step="0.01" name="rest" id="rest" hidden>

                <!-- Botão de submit -->
                <button type="submit" class="submit-button">
                    <i class="mdi mdi-cash-multiple"></i>
                    Processar Pagamento
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const amount = document.getElementById('amount');
        const value = document.getElementById('value');
        const textTitle = document.querySelector('#context-title');
        const result = document.getElementById('result-value');
        const rest = document.getElementById('rest');
        const submitButton = document.querySelector('.submit-button');

        // Função para atualizar cálculos
        function updateCalculations() {
            const amountValue = parseFloat(amount.value) || 0;
            const debtValue = parseFloat(value.value) || 0;
            const difference = amountValue - debtValue;

            // Atualiza valores
            result.textContent = Math.abs(difference).toFixed(2).replace('.', ',');
            rest.value = difference.toFixed(2);

            // Remove classes existentes
            result.classList.remove('debt-value', 'change-value');

            if (difference < 0) {
                textTitle.textContent = 'Dívida Restante';
                result.classList.add('debt-value');
                submitButton.innerHTML = '<i class="mdi mdi-cash-minus"></i>Pagamento Parcial';
            } else if (difference > 0) {
                textTitle.textContent = 'Troco a Devolver';
                result.classList.add('change-value');
                submitButton.innerHTML = '<i class="mdi mdi-cash-multiple"></i>Processar Pagamento';
            } else {
                textTitle.textContent = 'Pagamento Exato';
                result.classList.add('change-value');
                submitButton.innerHTML = '<i class="mdi mdi-check-circle"></i>Finalizar Pagamento';
            }

            // Validação visual do botão
            if (amountValue <= 0) {
                submitButton.style.opacity = '0.6';
                submitButton.style.cursor = 'not-allowed';
                submitButton.disabled = true;
            } else {
                submitButton.style.opacity = '1';
                submitButton.style.cursor = 'pointer';
                submitButton.disabled = false;
            }
        }

        // Inicializa cálculos
        updateCalculations();

        // Event listeners
        amount.addEventListener('input', updateCalculations);
        amount.addEventListener('keyup', updateCalculations);

        // Formatação automática do input
        amount.addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        // Animação das seções do formulário
        const formGroups = document.querySelectorAll('.form-group');
        formGroups.forEach((group, index) => {
            group.style.animationDelay = `${0.1 + (index * 0.05)}s`;
        });

        // Confirmação antes de enviar
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const amountValue = parseFloat(amount.value) || 0;
            const debtValue = parseFloat(value.value) || 0;
            const difference = amountValue - debtValue;

            let message = `Confirmar Pagamento:\n\n`;
            message += `Valor da dívida: ${debtValue.toFixed(2)} MZN\n`;
            message += `Valor recebido: ${amountValue.toFixed(2)} MZN\n`;

            if (difference < 0) {
                message += `Dívida restante: ${Math.abs(difference).toFixed(2)} MZN\n\n`;
                message += `Este é um pagamento parcial. Deseja continuar?`;
            } else if (difference > 0) {
                message += `Troco a devolver: ${difference.toFixed(2)} MZN\n\n`;
                message += `Confirma o processamento do pagamento?`;
            } else {
                message += `Pagamento exato!\n\n`;
                message += `Confirma a finalização da dívida?`;
            }

            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection