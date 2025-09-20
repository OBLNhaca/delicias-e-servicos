@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Dívidas')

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
        display: flex; /* Added for icon alignment */
        align-items: center; /* Added for icon alignment */
        gap: 1rem; /* Added for spacing between icon and text */
    }

    .page-header .header-icon { /* New class for the icon */
        font-size: 2.5rem;
        opacity: 0.9;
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
    }

    .page-header p {
        margin: 0.25rem 0 0 0;
        opacity: 0.85;
        font-size: 0.875rem;
        position: relative;
        z-index: 1;
    }

    /* Alert personalizado */
    .alert-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 1px solid #10b981;
        color: #065f46;
        border-radius: var(--radius-md);
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
        display: flex; /* Added for icon alignment */
        align-items: center; /* Added for icon alignment */
    }

    .alert-success .mdi { /* Changed from ::before to mdi class */
        font-size: 1.5rem; /* Adjusted icon size */
        color: var(--success-color);
        margin-right: 0.75rem; /* Spacing for the icon */
    }

    .alert-success strong {
        font-weight: 600;
    }

    /* Card principal */
    .main-card {
        background: white;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        border: 1px solid var(--border-color);
    }

    .card-header-modern {
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        position: relative;
        display: flex; /* Added for icon alignment */
        align-items: center; /* Added for icon alignment */
        gap: 0.5rem; /* Spacing between icon and text */
    }

    .card-header-modern h5 {
        font-size: 1.125rem;
        font-weight: 600;
        color: var(--text-primary);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .card-header-modern .mdi { /* Changed from ::before to mdi class */
        font-size: 1.5rem; /* Adjusted icon size */
        color: var(--primary-color); /* Color for the icon */
    }

    /* Seção de filtros */
    .filters-section {
        padding: 1rem 1.5rem;
        background: var(--background-light);
        border-bottom: 1px solid var(--border-color);
    }

    .search-container {
        position: relative;
        max-width: 350px;
    }

    .search-input {
        width: 100%;
        padding: 0.625rem 0.875rem 0.625rem 2.5rem;
        border: 1px solid var(--border-color);
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        transition: all 0.2s ease;
        background: white;
        box-shadow: var(--shadow-sm);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 1rem;
    }

    /* Estatísticas rápidas */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        background: white;
        border-bottom: 1px solid var(--border-color);
    }

    .stat-card {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        padding: 0.875rem;
        border-radius: var(--radius-sm);
        text-align: center;
        border: 1px solid var(--border-color);
        display: flex; /* Added for layout */
        flex-direction: column; /* Added for layout */
        align-items: center; /* Added for layout */
        justify-content: center; /* Added for layout */
        gap: 0.25rem; /* Spacing between elements */
    }

    .stat-card .stat-icon { /* New class for stat icons */
        font-size: 1.5rem;
        color: var(--primary-color);
        margin-bottom: 0.25rem;
    }

    .stat-number {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .stat-label {
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin-top: 0.125rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
    }

    /* Tabela moderna */
    .table-container {
        padding: 1.5rem;
        background: white;
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: var(--radius-sm);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        border: 1px solid var(--border-color);
    }

    .modern-table thead th {
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        color: var(--text-primary);
        font-weight: 600;
        padding: 0.75rem 1rem;
        text-align: left;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border-color);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .modern-table tbody td {
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        transition: background-color 0.15s ease;
        font-size: 0.875rem;
    }

    .modern-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badges modernas */
    .status-badge {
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

    .status-badge .mdi { /* New class for badge icons */
        font-size: 0.8rem; /* Adjusted size for badge icons */
        margin-right: 0.1rem;
    }


    /* Botões de ação modernos */
    .action-buttons {
        display: flex;
        gap: 0.375rem;
        align-items: center;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.2rem; /* Slightly larger buttons for better touch */
        height: 2.2rem; /* Slightly larger buttons for better touch */
        border: none;
        border-radius: var(--radius-sm);
        font-size: 1.1rem; /* Larger icon size */
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
        color: white; /* Ensure icons are white for better contrast */
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.4s;
    }

    .action-btn:hover::before {
        left: 100%;
    }

    .btn-view {
        background: linear-gradient(135deg, var(--success-color), #059669);
        box-shadow: 0 2px 4px rgba(16, 185, 129, 0.25);
    }

    .btn-view:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
    }

    .btn-edit {
        background: linear-gradient(135deg, var(--secondary-color), #4b5563);
        box-shadow: 0 2px 4px rgba(107, 114, 128, 0.25);
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #4b5563, #374151);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(107, 114, 128, 0.3);
    }

    .btn-pay { /* Changed from btn-delete to btn-pay for clarity */
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover)); /* Using primary color for payment */
        box-shadow: 0 2px 4px rgba(99, 102, 241, 0.25);
    }

    .btn-pay:hover {
        background: linear-gradient(135deg, var(--primary-hover), #3b82f6);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
    }

    .btn-delete-permanent { /* New style for actual deletion */
        background: linear-gradient(135deg, var(--danger-color), #dc2626);
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.25);
    }

    .btn-delete-permanent:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
    }


    /* Valor monetário destacado */
    .money-value {
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--primary-color);
        font-family: 'Segoe UI', system-ui, sans-serif;
    }

    /* Loading state and empty state */
    .empty-state { /* Renamed from loading-row for better semantics */
        text-align: center;
        padding: 3rem;
        color: var(--text-secondary);
        font-style: italic;
    }

    .empty-state .mdi {
        font-size: 3rem;
        opacity: 0.3;
        margin-bottom: 0.5rem;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .page-container {
            padding: 1rem;
        }

        .page-header {
            padding: 1rem;
            flex-direction: column; /* Stack header elements on small screens */
            align-items: flex-start;
            gap: 0.5rem;
        }

        .page-header h1 {
            font-size: 1.25rem;
        }

        .page-header p {
            font-size: 0.8rem;
        }

        .filters-section,
        .stats-container,
        .table-container {
            padding: 0.875rem;
        }

        .stats-container {
            grid-template-columns: 1fr;
            gap: 0.5rem;
        }

        .modern-table {
            font-size: 0.8rem;
        }

        .modern-table thead th,
        .modern-table tbody td {
            padding: 0.5rem 0.375rem;
        }

        .action-buttons {
            flex-direction: row;
            gap: 0.25rem;
        }

        .action-btn {
            width: 2rem; /* Slightly adjust for mobile */
            height: 2rem; /* Slightly adjust for mobile */
            font-size: 0.9rem; /* Adjust icon size for mobile */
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

    .main-card {
        animation: fadeInUp 0.6s ease-out;
    }

    .modern-table tbody tr {
        animation: fadeInUp 0.4s ease-out backwards;
    }

    /* Dynamic animation delays via JS, so these can be removed */
    /*
    .modern-table tbody tr:nth-child(1) {
        animation-delay: 0.1s;
    }
    .modern-table tbody tr:nth-child(2) {
        animation-delay: 0.15s;
    }
    .modern-table tbody tr:nth-child(3) {
        animation-delay: 0.2s;
    }
    .modern-table tbody tr:nth-child(4) {
        animation-delay: 0.25s;
    }
    .modern-table tbody tr:nth-child(5) {
        animation-delay: 0.3s;
    }
    */
</style>

<div class="page-container">
    <div class="page-header">
        <i class="mdi mdi-currency-usd header-icon"></i> {{-- MDI Icon for Debts --}}
        <div>
            <h1>Gestão de Dívidas</h1>
            <p>Controle e acompanhe todas as dívidas pendentes dos seus clientes</p>
        </div>
    </div>

    @if($message = Session('success'))
    <div class="alert alert-success">
        <i class="mdi mdi-check-circle-outline"></i> {{-- MDI Icon for Success --}}
        <strong>{{ $message }}</strong>
    </div>
    @endif

    <div class="main-card">
        <div class="card-header-modern">
            <i class="mdi mdi-format-list-bulleted"></i> {{-- MDI Icon for List --}}
            <h5>Lista de Dívidas</h5>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <i class="mdi mdi-credit-card-multiple-outline stat-icon"></i> {{-- MDI Icon for Total Debts --}}
                <div class="stat-number">{{ count($debts) }}</div>
                <div class="stat-label">Total de Dívidas</div>
            </div>
            <div class="stat-card">
                <i class="mdi mdi-cash-check stat-icon text-success"></i> {{-- MDI Icon for Paid Debts --}}
                <div class="stat-number">{{ count(array_filter($debts->toArray(), function($debt) { return $debt['paid'] == 1; })) }}</div>
                <div class="stat-label">Dívidas Pagas</div>
            </div>
            <div class="stat-card">
                <i class="mdi mdi-cash-minus stat-icon text-warning"></i> {{-- MDI Icon for Pending Debts --}}
                <div class="stat-number">{{ count(array_filter($debts->toArray(), function($debt) { return $debt['paid'] == 0; })) }}</div>
                <div class="stat-label">Dívidas Pendentes</div>
            </div>
            <div class="stat-card">
                <i class="mdi mdi-currency-usd stat-icon text-primary"></i> {{-- MDI Icon for Total Value --}}
                <div class="stat-number">{{ number_format(array_sum(array_column($debts->toArray(), 'value')), 2, ',', '.') }} MZN</div>
                <div class="stat-label">Valor Total em Dívidas</div>
            </div>
        </div>

        <div class="filters-section">
            <div class="search-container">
                <i class="mdi mdi-magnify search-icon"></i>
                <input
                    type="text"
                    id="filterInput"
                    class="search-input"
                    placeholder="Pesquisar por produto, cliente ou contacto..."
                    aria-label="Filtro de dívidas"
                    onkeyup="filterTable()">
            </div>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Produto</th>
                            <th>Cliente</th>
                            <th>Contacto</th>
                            <th>Valor</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="debitsTableBody">
                        @forelse($debts as $debt)
                        <tr>
                            <td>
                                <span style="font-weight: 600; color: var(--text-secondary);">
                                    {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $product_names[$loop->index] }}</strong>
                            </td>
                            <td>{{ $enterpriseName[$loop->index] }}</td>
                            <td>
                                <a href="tel:{{ $enterprisePhone[$loop->index] }}" style="color: var(--primary-color); text-decoration: none;">
                                    <i class="mdi mdi-phone-outline me-1"></i>{{ $enterprisePhone[$loop->index] }}
                                </a>
                            </td>
                            <td>
                                <span class="money-value">{{ number_format($debt->value, 2, ',', '.') }} MZN</span>
                            </td>
                            <td>
                                <span class="status-badge {{ $debt->paid ? 'badge-paid' : 'badge-pending' }}">
                                    @if($debt->paid)
                                        <i class="mdi mdi-check-circle-outline"></i> Pago
                                    @else
                                        <i class="mdi mdi-timer-sand"></i> Pendente
                                    @endif
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('debts.show', $debt->id) }}" class="action-btn btn-view" title="Visualizar Detalhes">
                                        <i class="mdi mdi-eye-outline"></i>
                                    </a>
                                    @if(!$debt->paid)
                                    <a href="{{ route('debts.edit', $debt->id) }}" class="action-btn btn-edit" title="Editar Dívida">
                                        <i class="mdi mdi-pencil-outline"></i>
                                    </a>

                                    <form method="POST" action="{{ route('debts.destroy', $debt->id) }}" style="display: inline;">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="action-btn btn-pay" title="Marcar como Pago"
                                            onclick="return confirm('Tem certeza que deseja marcar esta dívida como paga?')">
                                            <i class="mdi mdi-cash-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                    {{-- Optional: Add a permanent delete button if needed, but 'destroy' is used for marking as paid --}}
                                    {{--
                                    <form method="POST" action="{{ route('debts.forceDelete', $debt->id) }}" style="display: inline;">
                                        @method('DELETE')
                                        @csrf
                                        <button type="submit" class="action-btn btn-delete-permanent" title="Excluir Permanentemente"
                                            onclick="return confirm('AVISO: Esta ação irá EXCLUIR permanentemente a dívida! Tem certeza?')">
                                            <i class="mdi mdi-trash-can-outline"></i>
                                        </button>
                                    </form>
                                    --}}
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="mdi mdi-inbox-outline"></i>
                                <br>
                                <strong>Nenhuma dívida encontrada</strong>
                                <br>
                                <small>Não existem dívidas registadas no momento</small>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // Filtro da tabela melhorado
    function filterTable() {
        const input = document.getElementById('filterInput');
        const filter = input.value.toLowerCase().trim();
        const tableBody = document.getElementById('debitsTableBody');
        const rows = tableBody.getElementsByTagName('tr');
        let visibleRows = 0;

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];

            // Pula linha vazia (initial empty state or no results state)
            if (row.classList.contains('empty-state-row') || row.querySelector('.empty-state')) {
                row.style.display = 'none'; // Hide initial empty state if data is present
                continue;
            }

            const cells = row.getElementsByTagName('td');
            let shouldShow = false;

            if (cells.length > 1) { // Ensure row has enough columns to search
                const productName = cells[1].textContent || cells[1].innerText;
                const clientName = cells[2].textContent || cells[2].innerText;
                const contact = cells[3].textContent || cells[3].innerText;
                const value = cells[4].textContent || cells[4].innerText;
                const status = cells[5].textContent || cells[5].innerText;

                const searchText = `${productName} ${clientName} ${contact} ${value} ${status}`.toLowerCase();
                shouldShow = searchText.includes(filter); // Use includes for partial matching
            }

            if (shouldShow) {
                row.style.display = '';
                visibleRows++;
            } else {
                row.style.display = 'none';
            }
        }

        // Mostra mensagem se nenhum resultado for encontrado após o filtro
        updateEmptyState(visibleRows === 0 && filter !== '');
    }

    // Atualiza estado vazio ou de "nenhum resultado"
    function updateEmptyState(isEmpty) {
        const tableBody = document.getElementById('debitsTableBody');
        let emptyRow = tableBody.querySelector('.no-results-filter-row'); // Specific class for filtered empty state

        if (isEmpty) {
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.className = 'no-results-filter-row'; // Add new class
                emptyRow.innerHTML = `
                    <td colspan="7" class="empty-state">
                        <i class="mdi mdi-magnify-close"></i>
                        <br>
                        <strong>Nenhum resultado encontrado</strong>
                        <br>
                        <small>Tente ajustar os termos da sua pesquisa</small>
                    </td>
                `;
                tableBody.appendChild(emptyRow);
            }
            emptyRow.style.display = '';
            // Hide the original "Nenhuma dívida encontrada" if it exists
            const originalEmptyRow = tableBody.querySelector('.initial-empty-state-row');
            if(originalEmptyRow) originalEmptyRow.style.display = 'none';

        } else if (emptyRow) {
            emptyRow.style.display = 'none';
        }
    }

    // Handle initial empty state for the table when no debts are loaded
    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.getElementById('debitsTableBody');
        const rows = tableBody.querySelectorAll('tr');

        // Assign animation delays only to data rows
        rows.forEach((row, index) => {
            if (!row.classList.contains('empty-state-row') && !row.querySelector('.empty-state')) {
                row.style.animationDelay = `${0.1 + (index * 0.05)}s`;
            }
        });

        // Add a class to the initial empty state row if it exists
        const initialEmptyRow = tableBody.querySelector('.empty-state');
        if (initialEmptyRow && rows.length === 1) { // Only one row and it's the empty state
            initialEmptyRow.closest('tr').classList.add('initial-empty-state-row');
        }
    });


    // Confirmation for "Pay Debt" (currently using destroy route)
    document.querySelectorAll('.btn-pay').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');

            if (confirm('⚠️ ATENÇÃO!\n\nTem certeza que deseja marcar esta dívida como paga?\nEsta ação não pode ser desfeita.')) {
                form.submit();
            }
        });
    });

    // If you add a separate "permanent delete" button
    document.querySelectorAll('.btn-delete-permanent').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');

            if (confirm('🚨 EXCLUSÃO PERMANENTE!\n\nVocê tem certeza absoluta que deseja EXCLUIR esta dívida permanentemente?\nEsta ação é irreversível.')) {
                form.submit();
            }
        });
    });
</script>
@endsection