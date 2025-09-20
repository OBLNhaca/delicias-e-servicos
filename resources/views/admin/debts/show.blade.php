@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Detalhes da Dívida')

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

    /* Layout e Fundo */
    .page-container {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    /* Breadcrumb */
    .breadcrumb-modern {
        background: white;
        padding: 0.75rem 1.25rem;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        margin-bottom: 1.5rem;
        border: 1px solid var(--border-color);
    }

    .breadcrumb-item {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "\F014F"; /* mdi-chevron-right */
        font-family: 'Material Design Icons';
        color: var(--text-secondary);
        margin: 0 0.5rem;
    }

    .breadcrumb-item.active {
        color: var(--primary-color);
        font-weight: 500;
    }

    /* Header da Página */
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

    .page-header h1::before {
        content: '\F01D4'; /* mdi-cash-multiple for debts */
        font-family: 'Material Design Icons';
        font-size: 1.5rem;
    }

    .debt-id {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 500;
    }

    /* Card de Detalhes */
    .detail-card {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
        animation: fadeInUp 0.6s ease-out;
    }

    /* Seção de Informações */
    .info-section {
        padding: 1.5rem;
    }

    .info-row {
        display: flex;
        align-items: center;
        padding: 0.875rem 0;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.15s ease;
    }

    .info-row:hover {
        background-color: #f8fafc;
        margin: 0 -1.5rem;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        flex: 0 0 200px;
        font-weight: 500;
        color: var(--text-secondary);
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-value {
        flex: 1;
        color: var(--text-primary);
        font-size: 0.875rem;
        font-weight: 500;
    }

    /* Ícones para cada campo (usando MDI font codes) */
    .info-label::before {
        font-family: 'Material Design Icons'; /* Essencial para que os ícones MDI funcionem */
        font-size: 1rem;
        color: var(--primary-color);
        opacity: 0.7;
    }

    .info-label[data-field="product"]::before { content: '\F0322'; } /* mdi-package-variant */
    .info-label[data-field="client"]::before { content: '\F0004'; } /* mdi-account */
    .info-label[data-field="contact"]::before { content: '\F0339'; } /* mdi-phone */
    .info-label[data-field="value"]::before { content: '\F0176'; } /* mdi-currency-usd */
    .info-label[data-field="status"]::before { content: '\F0133'; } /* mdi-check-circle */
    .info-label[data-field="date"]::before { content: '\F0153'; } /* mdi-calendar */

    /* Status badge (com MDI, não emojis) */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    .badge-paid {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .badge-pending {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .badge-paid::before {
        content: '\F012C'; /* mdi-check (ou mdi-check-bold '\F012D') */
        font-family: 'Material Design Icons';
        font-weight: normal; /* Override bold from previous emoji style */
        font-size: 0.875rem;
    }

    .badge-pending::before {
        content: '\F0429'; /* mdi-timer-sand (ou mdi-clock-outline '\F0150') */
        font-family: 'Material Design Icons';
        font-size: 0.875rem;
    }

    /* Valor monetário destacado */
    .money-value {
        font-weight: 600;
        font-size: 1rem;
        color: var(--primary-color);
        font-family: 'Segoe UI', system-ui, sans-serif;
        background: linear-gradient(135deg, #f0f4ff, #e0e8ff);
        padding: 0.375rem 0.75rem;
        border-radius: var(--radius-sm);
        border: 1px solid #c7d2fe;
        display: inline-block;
    }

    /* Link para telefone */
    .phone-link {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 500;
        transition: color 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .phone-link:hover {
        color: var(--primary-hover);
        text-decoration: underline;
    }

    .phone-link::after {
        content: '\F0339'; /* mdi-phone para indicar que é clicável */
        font-family: 'Material Design Icons';
        font-size: 0.875rem;
        opacity: 0.7;
    }

    /* Data formatada */
    .date-value {
        font-family: 'Segoe UI', system-ui, sans-serif;
        color: var(--text-secondary);
        background: var(--background-light);
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-sm);
        font-size: 0.8125rem;
        display: inline-block;
    }

    /* Footer de Ações */
    .actions-footer {
        background: var(--background-light);
        padding: 1.25rem 1.5rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap; /* Para melhor responsividade em botões */
    }

    /* Botões Modernos */
    .modern-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        border: none;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .modern-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.4s;
    }

    .modern-btn:hover::before {
        left: 100%;
    }

    .btn-success-modern {
        background: linear-gradient(135deg, var(--success-color), #059669);
        color: white;
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.25);
    }

    .btn-success-modern:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
        color: white;
    }

    .btn-danger-modern {
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
        color: white;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.25);
    }

    .btn-danger-modern:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
        color: white;
    }

    .btn-secondary-modern {
        background: linear-gradient(135deg, var(--secondary-color), #4b5563);
        color: white;
        box-shadow: 0 2px 4px rgba(107, 114, 128, 0.25);
    }

    .btn-secondary-modern:hover {
        background: linear-gradient(135deg, #4b5563, #374151);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(107, 114, 128, 0.3);
        color: white;
    }

    .btn-back {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
        color: var(--text-primary);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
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

        .info-section {
            padding: 1rem;
        }

        .info-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
            margin: 0 -1rem; /* Adjust horizontal padding for hover */
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .info-label {
            flex: none;
            font-size: 0.8125rem;
        }

        .info-value {
            font-size: 0.8125rem;
        }

        .actions-footer {
            padding: 1rem;
            flex-direction: column;
            gap: 0.5rem;
        }

        .modern-btn {
            width: 100%;
            justify-content: center;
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

    .info-row {
        animation: fadeInUp 0.4s ease-out backwards;
    }

    .info-row:nth-child(1) { animation-delay: 0.1s; }
    .info-row:nth-child(2) { animation-delay: 0.15s; }
    .info-row:nth-child(3) { animation-delay: 0.2s; }
    .info-row:nth-child(4) { animation-delay: 0.25s; }
    .info-row:nth-child(5) { animation-delay: 0.3s; }
    .info-row:nth-child(6) { animation-delay: 0.35s; }
</style>

<div class="page-container">
    @php
        $product_name = '';
        foreach ($product_names as $p_name) {
            $product_name .= $p_name . ', ';
        }
        $product_name = rtrim($product_name, ', '); // Remove a última vírgula
    @endphp

    <nav class="breadcrumb-modern">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('debts.index') }}" style="color: var(--primary-color); text-decoration: none;">
                    Dívidas
                </a>
            </li>
            <li class="breadcrumb-item active">
                Detalhes #{{ str_pad($debt->id, 3, '0', STR_PAD_LEFT) }}
            </li>
        </ol>
    </nav>

    <div class="page-header">
        <h1>
            Detalhes da Dívida
            <span class="debt-id">#{{ str_pad($debt->id, 3, '0', STR_PAD_LEFT) }}</span>
        </h1>
    </div>

    <div class="detail-card">
        <div class="info-section">
            <div class="info-row">
                <div class="info-label" data-field="product">
                    Nome do Produto
                </div>
                <div class="info-value">
                    <strong>{{ $product_name ?: 'Não especificado' }}</strong>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="client">
                    Nome do Cliente
                </div>
                <div class="info-value">
                    {{ $enterpriseName }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="contact">
                    Contacto do Cliente
                </div>
                <div class="info-value">
                    <a href="tel:{{ $enterprisePhone }}" class="phone-link">
                        {{ $enterprisePhone }}
                    </a>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="value">
                    Valor
                </div>
                <div class="info-value">
                    <span class="money-value">
                        {{ number_format($debt->value, 2, ',', '.') }} MZN
                    </span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="status">
                    Status do Pagamento
                </div>
                <div class="info-value">
                    <span class="status-badge {{ $debt->paid ? 'badge-paid' : 'badge-pending' }}">
                        {{ $debt->paid ? 'Pago' : 'Pendente' }}
                    </span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="date">
                    Data de Registo
                </div>
                <div class="info-value">
                    <span class="date-value">
                        {{ \Carbon\Carbon::parse($debt->created_at)->format('d/m/Y às H:i') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="actions-footer">
            <a href="{{ route('debts.index') }}" class="modern-btn btn-back">
                <i class="mdi mdi-arrow-left"></i>
                Voltar à Lista
            </a>
            
            <div style="margin-left: auto; display: flex; gap: 0.75rem;">
                {{-- Only show Edit button if debt is pending --}}
                @if(!$debt->paid)
                    <a href="{{ route('debts.edit', $debt->id) }}" class="modern-btn btn-secondary-modern">
                        <i class="mdi mdi-pencil-outline"></i>
                        Editar
                    </a>
                @endif
                
                {{-- "Marcar como Pago" button - only if not paid --}}
                @if(!$debt->paid)
                    <form action="{{ route('debts.markAsPaid', $debt->id) }}" method="POST" style="display: inline;" id="markAsPaidForm">
                        @method('PUT') {{-- Ou PATCH, dependendo da sua rota Laravel --}}
                        @csrf
                        <button type="submit" class="modern-btn btn-success-modern"
                                onclick="return confirmMarkAsPaid()">
                            <i class="mdi mdi-check-circle-outline"></i>
                            Marcar como Pago
                        </button>
                    </form>
                @endif

                {{-- Exemplo de botão para Excluir permanentemente (se necessário) --}}
                {{-- Se você realmente quiser uma funcionalidade de exclusão total, use este bloco:
                <form action="{{ route('debts.destroy', $debt->id) }}" method="POST" style="display: inline;">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="modern-btn btn-danger-modern"
                            onclick="return confirm('⚠️ ATENÇÃO!\n\nTem certeza que deseja ELIMINAR ESTA DÍVIDA PERMANENTEMENTE?\nEsta ação não pode ser desfeita.')">
                        <i class="mdi mdi-delete-outline"></i>
                        Eliminar Dívida
                    </button>
                </form>
                --}}
            </div>
        </div>
    </div>
</div>

<script>
    // Animação suave ao carregar
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.info-row');
        rows.forEach((row, index) => {
            row.style.animationDelay = `${0.1 + (index * 0.05)}s`;
        });
    });

    // Confirmação para "Marcar como Pago"
    function confirmMarkAsPaid() {
        const debtId = "{{ str_pad($debt->id, 3, '0', STR_PAD_LEFT) }}";
        const clientName = "{{ $enterpriseName }}";
        const debtValue = "{{ number_format($debt->value, 2, ',', '.') }} MZN";

        const confirmed = confirm(
            `✅ CONFIRMAÇÃO DE PAGAMENTO\n\nVocê está prestes a MARCAR COMO PAGA a dívida #${debtId}:\n\n` +
            `• Cliente: ${clientName}\n` +
            `• Valor: ${debtValue}\n\n` +
            `Tem certeza que deseja registrar este pagamento?`
        );
        return confirmed;
    }

    // Copiar informações para área de transferência (clique duplo)
    document.querySelectorAll('.info-value').forEach(element => {
        element.addEventListener('dblclick', function() {
            const text = this.textContent.trim();
            navigator.clipboard.writeText(text).then(() => {
                // Feedback visual rápido
                const originalBg = this.style.backgroundColor;
                const originalTransition = this.style.transition;
                
                this.style.backgroundColor = '#d1fae5'; /* Cor de sucesso */
                this.style.transition = 'background-color 0.3s ease';
                
                setTimeout(() => {
                    this.style.backgroundColor = originalBg;
                    this.style.transition = originalTransition;
                }, 500);
            }).catch(err => {
                console.error('Falha ao copiar texto: ', err);
                // alert('Erro ao copiar para a área de transferência.');
            });
        });
    });
</script>
@endsection