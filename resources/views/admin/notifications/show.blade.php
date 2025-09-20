@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Detalhes da Notificação')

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

    /* Breadcrumb moderno */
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

    .page-header h1::before {
        content: '\F03E0'; /* mdi-bell (for notifications) */
        font-family: 'Material Design Icons';
        font-size: 1.5rem;
    }

    /* Card principal */
    .detail-card {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
        animation: fadeInUp 0.6s ease-out;
    }

    /* Seção de informações */
    .info-section {
        padding: 1.5rem;
    }

    .info-row {
        display: flex;
        align-items: flex-start; /* Align items to start for multi-line content */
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
        flex: 0 0 150px; /* Adjusted width for labels */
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
        word-break: break-word; /* Ensure long content breaks properly */
    }

    /* Ícones para cada campo */
    .info-label::before {
        font-family: 'Material Design Icons'; /* Ensure this font is loaded in your app.blade.php */
        font-size: 1rem;
        color: var(--primary-color);
        opacity: 0.7;
    }

    .info-label[data-field="title"]::before { content: '\F0126'; } /* mdi-format-title */
    .info-label[data-field="content"]::before { content: '\F0440'; } /* mdi-text-box-outline */
    .info-label[data-field="state"]::before { content: '\F0133'; } /* mdi-check-circle for status */
    .info-label[data-field="date"]::before { content: '\F0153'; } /* mdi-calendar */

    /* Estado da notificação badge */
    .state-badge {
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

    .badge-read {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .badge-unread {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fcd34d;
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

    /* Footer com ações */
    .actions-footer {
        background: var(--background-light);
        padding: 1.25rem 1.5rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap; /* Allow buttons to wrap on smaller screens */
    }

    /* Botões modernos */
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
            margin-bottom: 0.25rem; /* Space between label and value on small screens */
        }

        .info-value {
            font-size: 0.8125rem;
        }

        .actions-footer {
            padding: 1rem;
            flex-direction: column;
            gap: 0.5rem;
            align-items: stretch; /* Stretch buttons to full width */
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
</style>

<div class="page-container">
    <nav class="breadcrumb-modern">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('notifications.index') }}" style="color: var(--primary-color); text-decoration: none;">
                    Notificações
                </a>
            </li>
            <li class="breadcrumb-item active">
                Detalhes #{{ str_pad($notification->id, 3, '0', STR_PAD_LEFT) }}
            </li>
        </ol>
    </nav>

    <div class="page-header">
        <h1>
            Detalhes da Notificação
            <span class="debt-id">#{{ str_pad($notification->id, 3, '0', STR_PAD_LEFT) }}</span>
        </h1>
    </div>

    <div class="detail-card">
        <div class="info-section">
            <div class="info-row">
                <div class="info-label" data-field="title">
                    Título
                </div>
                <div class="info-value">
                    <strong>{{ $notification->title }}</strong>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="content">
                    Conteúdo
                </div>
                <div class="info-value">
                    {{ $notification->content }}
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="state">
                    Estado
                </div>
                <div class="info-value">
                    <span class="state-badge {{ $notification->state == 'read' ? 'badge-read' : 'badge-unread' }}">
                        @if($notification->state == 'read')
                            <i class="mdi mdi-eye-check-outline"></i> Lido
                        @else
                            <i class="mdi mdi-eye-off-outline"></i> Não lido
                        @endif
                    </span>
                </div>
            </div>

            <div class="info-row">
                <div class="info-label" data-field="date">
                    Data de Registo
                </div>
                <div class="info-value">
                    <span class="date-value">
                        {{ \Carbon\Carbon::parse($notification->created_at)->format('d/m/Y às H:i') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="actions-footer">
            <a href="{{ route('notifications.index') }}" class="modern-btn btn-back">
                <i class="mdi mdi-arrow-left"></i>
                Voltar à Lista
            </a>
            
            <div style="margin-left: auto; display: flex; gap: 0.75rem;">
                @if ($notification->type === 'debt_related' && $notification->key)
                <a class="modern-btn btn-secondary-modern" href="{{ route('debts.show', $notification->key) }}">
                    <i class="mdi mdi-cash-multiple"></i>
                    Ver dívida
                </a>
                @endif
                
                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirmDeleteNotification();">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="modern-btn btn-danger-modern">
                        <i class="mdi mdi-delete-outline"></i>
                        Excluir
                    </button>
                </form>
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

    // Confirmação para exclusão
    function confirmDeleteNotification() {
        const notificationId = "{{ str_pad($notification->id, 3, '0', STR_PAD_LEFT) }}";
        const notificationTitle = "{{ $notification->title }}";
        
        const confirmed = confirm(
            `⚠️ ATENÇÃO!\n\nTem certeza que deseja EXCLUIR permanentemente a notificação "${notificationTitle}" (#${notificationId})?\nEsta ação não pode ser desfeita.`
        );
        return confirmed;
    }

    // Copiar informações para área de transferência (clique duplo)
    document.querySelectorAll('.info-value').forEach(element => {
        element.addEventListener('dblclick', function() {
            const text = this.textContent.trim();
            navigator.clipboard.writeText(text).then(() => {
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
            });
        });
    });
</script>
@endsection