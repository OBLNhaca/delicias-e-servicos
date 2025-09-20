@extends('layouts.admin.app')
@section('title', 'Dashboard')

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

    /* Estilos do Modal */
    .modal-content {
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        border: none; /* Remove default border */
        overflow: hidden; /* Ensures rounded corners apply to children */
    }

    /* Cabeçalho do Modal */
    .notification-header {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        color: white;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .notification-header::before {
        content: '\F03E0'; /* mdi-bell icon */
        font-family: 'Material Design Icons';
        position: absolute;
        bottom: -10px;
        left: -10px;
        font-size: 5rem; /* Large icon for subtle background effect */
        color: rgba(255, 255, 255, 0.1);
        z-index: 0;
    }

    .notification-header h3 {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        position: relative; /* Ensure text is above ::before */
        z-index: 1;
    }

    .notification-header .btn-close {
        filter: invert(1); /* Makes the close button white */
        opacity: 0.8;
        transition: opacity 0.2s ease;
        position: relative;
        z-index: 1;
    }

    .notification-header .btn-close:hover {
        opacity: 1;
    }

    /* Corpo do Modal */
    .modal-body {
        padding: 1.5rem;
        background-color: var(--background-light);
        max-height: 70vh; /* Limit height for scrollability */
        overflow-y: auto; /* Enable scrolling */
    }

    /* Estilo de Notificação Individual */
    .notification-item {
        background-color: white;
        padding: 1rem 1.25rem;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-sm);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid var(--border-color);
        cursor: pointer;
        position: relative;
        overflow: hidden; /* For pseudo-element */
    }

    .notification-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .notification-icon {
        font-family: 'Material Design Icons';
        font-size: 1.5rem;
        color: var(--primary-color);
        flex-shrink: 0; /* Prevent icon from shrinking */
        margin-top: 0.125rem; /* Align with text baseline */
    }

    .notification-content {
        flex-grow: 1;
    }

    .notification-title {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
        line-height: 1.3;
        font-size: 1rem;
    }

    .notification-text {
        color: var(--text-secondary);
        font-size: 0.875rem;
        line-height: 1.4;
    }

    .notification-time {
        font-size: 0.75rem;
        color: var(--text-secondary);
        white-space: nowrap; /* Keep time on single line */
        margin-left: 0.75rem; /* Space from content */
        flex-shrink: 0;
    }

    /* Notificação não lida */
    .notification-unread {
        background-color: #e0f2fe; /* Lighter blue for unread */
        border-left: 5px solid var(--primary-color); /* Highlight unread */
        padding-left: calc(1.25rem - 5px); /* Adjust padding due to border */
    }

    .notification-unread .notification-icon {
        color: var(--primary-hover);
    }

    /* Rodapé do Modal */
    .modal-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border-color);
        background-color: white;
        display: flex;
        justify-content: flex-end; /* Align buttons to the right */
        gap: 0.75rem;
    }

    .modal-footer .btn {
        padding: 0.625rem 1.25rem;
        border-radius: var(--radius-sm);
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .modal-footer .btn-secondary {
        background-color: #e2e8f0;
        color: var(--text-secondary);
        border: 1px solid #cbd5e1;
    }

    .modal-footer .btn-secondary:hover {
        background-color: #cbd5e1;
        color: var(--text-primary);
    }

    .modal-footer .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        color: white;
        border: none;
        box-shadow: var(--shadow-sm);
    }

    .modal-footer .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-hover), #3730a3);
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }
</style>
<div class="row">
    <div class="col-sm-12">
        <div class="home-tab">
            <!-- Cabeçalho com informações do usuário -->
            <div class="d-sm-flex align-items-center justify-content-between border-bottom mb-4">
                <div>
                    <h4 class="mb-0">Bem-vindo, {{ Auth::user()->name }}!</h4>
                    <small class="text-muted">
                        @if($isAdmin)
                            Administrador - Visualização Global
                        @else
                            Vendedor - Suas Vendas
                        @endif
                    </small>
                </div>
                @if($isAdmin)
                <div class="btn-wrapper" id="reportsBtn">
                    <a href="{{ route('report', ['date' => \Carbon\Carbon::now()->format('Ymd'), 'day']) }}" target="_blank" class="btn btn-outline-dark btn-sm daily-report">
                        <i class="mdi mdi-tent"></i> Relatório Diário
                    </a>
                    <a href="{{ route('report', ['date' => \Carbon\Carbon::now()->format('Y-m-d'), 'week']) }}" target="_blank" class="btn btn-outline-dark btn-sm weekly-report">
                        <i class="mdi mdi-calendar-today"></i> Relatório Semanal
                    </a>
                    <a href="{{ route('report', ['date' => \Carbon\Carbon::now()->format('Ym'), 'month']) }}" target="_blank" class="btn btn-outline-dark btn-sm monthly-report">
                        <i class="mdi mdi-calendar-blank"></i> Relatório Mensal
                    </a>
                </div>
                @else
                <div class="text-right">
                    <small class="text-muted">Hoje: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</small>
                </div>
                @endif
            </div>

            <div class="tab-content tab-content-basic">
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    
                    <!-- Cards de Métricas -->
                    <div class="row mb-4">
                        @if($isAdmin)
                            @php
                            $aquisition = $stock->aquisition_value ?? 0;
                            $obtained = $stock->obtained_value ?? 0;
                            $estimatedProfit = $stock->estimated_profit ?? 0;
                            @endphp

                            <div class="col-12 col-md-6 col-lg-3 mb-3">
                                <div class="modern-card">
                                    <div class="modern-card-header icon-blue-header">
                                        <i class="mdi mdi-warehouse"></i>
                                        Valor do Estoque
                                    </div>
                                    <div class="modern-card-body">
                                        <h4 class="mb-0">{{ number_format($aquisition, 2, ',', '.') }} MZN</h4>
                                        <small class="text-muted">Investimento atual</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3 mb-3">
                                <div class="modern-card">
                                    <div class="modern-card-header icon-green-header">
                                        <i class="mdi mdi-cash-multiple"></i>
                                        Receita Total
                                    </div>
                                    <div class="modern-card-body">
                                        <h4 class="mb-0">{{ number_format($totalOfSales, 2, ',', '.') }} MZN</h4>
                                        <small class="text-muted">{{ $sales }} vendas realizadas</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3 mb-3">
                                <div class="modern-card">
                                    <div class="modern-card-header icon-orange-header">
                                        <i class="mdi mdi-bank"></i>
                                        Saldo Atual
                                    </div>
                                    <div class="modern-card-body">
                                        <h4 class="mb-0">{{ number_format($totalOfSales - $aquisition - $expenseValue, 2, ',', '.') }} MZN</h4>
                                        <small class="text-muted">Lucro líquido</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3 mb-3">
                                <div class="modern-card">
                                    <div class="modern-card-header icon-red-header">
                                        <i class="mdi mdi-credit-card-remove"></i>
                                        Dívidas Ativas
                                    </div>
                                    <div class="modern-card-body">
                                        <h4 class="mb-0">{{ $debts }}</h4>
                                        <small class="text-muted">Dívidas este mês</small>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Cards para Vendedor -->
                            <div class="col-12 col-md-6 mb-3">
                                <div class="modern-card">
                                    <div class="modern-card-header icon-green-header">
                                        <i class="mdi mdi-cash-multiple"></i>
                                        Suas Vendas Hoje
                                    </div>
                                    <div class="modern-card-body">
                                        <h4 class="mb-0">{{ number_format($dailySales ?? 0, 2, ',', '.') }} MZN</h4>
                                        <small class="text-muted">{{ $dailySalesCount ?? 0 }} vendas realizadas</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 mb-3">
                                <div class="modern-card">
                                    <div class="modern-card-header icon-blue-header">
                                        <i class="mdi mdi-calendar-month"></i>
                                        Total do Mês
                                    </div>
                                    <div class="modern-card-body">
                                        <h4 class="mb-0">{{ number_format($monthlySales ?? 0, 2, ',', '.') }} MZN</h4>
                                        <small class="text-muted">{{ $monthlySalesCount ?? 0 }} vendas este mês</small>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Gráficos -->
                    <div class="row">
                        <!-- Vendas dos últimos 7 dias -->
                        <div class="col-12 col-lg-8 mb-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">
                                        @if($isAdmin)
                                            Vendas dos Últimos 7 Dias
                                        @else
                                            Suas Vendas - Últimos 7 Dias
                                        @endif
                                    </h5>
                                    <small class="text-muted">Receita por dia</small>
                                </div>
                                <div class="card-body">
                                    <canvas id="salesChart" height="80"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Produtos mais vendidos -->
                        <div class="col-12 col-lg-4 mb-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        @if($isAdmin)
                                            Produtos Mais Vendidos
                                        @else
                                            Seus Produtos Mais Vendidos
                                        @endif
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="topProductsChart" height="160"></canvas>
                                </div>
                            </div>
                        </div>

                        @if($isAdmin)
                            <!-- Vendas por mês - Apenas para Admin -->
                            <div class="col-12 col-lg-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Vendas por Mês</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="monthlyChart" height="100"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Gastos por categoria - Apenas para Admin -->
                            <div class="col-12 col-lg-6 mb-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Gastos por Categoria</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="expensesChart" height="100"></canvas>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    @if($isAdmin)
                    <!-- Resumo rápido -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">
                                        
                                            Resumo Rápido
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($isAdmin)
                                        <div class="row">
                                            <div class="col-md-3 text-center">
                                                <div class="quick-stat">
                                                    <i class="mdi mdi-package-variant icon-lg text-primary"></i>
                                                    <h4>{{ $products }}</h4>
                                                    <p class="text-muted">Produtos</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-center">
                                                <div class="quick-stat">
                                                    <i class="mdi mdi-cart icon-lg text-success"></i>
                                                    <h4>{{ $sales }}</h4>
                                                    <p class="text-muted">Vendas</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-center">
                                                <div class="quick-stat">
                                                    <i class="mdi mdi-cash-remove icon-lg text-warning"></i>
                                                    <h4>{{ number_format($expenseValue, 0, ',', '.') }} MZN</h4>
                                                    <p class="text-muted">Gastos</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3 text-center">
                                                <div class="quick-stat">
                                                    <i class="mdi mdi-bell icon-lg text-danger"></i>
                                                    <h4>{{ $notifications->count() }}</h4>
                                                    <p class="text-muted">Notificações</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    @if(!$isAdmin)
                        <!-- Vendas Recentes - Apenas para Vendedor -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Suas Vendas Recentes</h5>
                                        <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary">Ver todas</a>
                                    </div>
                                    <div class="card-body">
                                        @if(isset($recentSales) && $recentSales->count() > 0)
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Data</th>
                                                            <th>Cliente</th>
                                                            <th>Produto</th>
                                                            <th>Valor</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($recentSales as $sale)
                                                        <tr>
                                                            <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                                                            <td>{{ $sale->customer_name ?? 'Cliente Geral' }}</td>
                                                            <td>{{ $sale->product->name ?? 'N/A' }}</td>
                                                            <td>{{ number_format($sale->total_value, 2, ',', '.') }} MZN</td>
                                                            <td>
                                                                <span class="badge bg-success">Concluída</span>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="text-center py-4">
                                                <i class="mdi mdi-cart-outline" style="font-size: 3rem; color: #ccc;"></i>
                                                <p class="text-muted mt-2">Nenhuma venda realizada ainda</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>



@if(!$notifications->isEmpty())
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"> {{-- Added modal-dialog-centered for better placement --}}
        <div class="modal-content">
            <div class="modal-header notification-header">
                <h3 class="modal-title text-uppercase" id="notificationModalLabel">Notificações</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                @foreach ($notifications as $notification)
                <a href="{{ route('notifications.show', $notification->id) }}" class="notification-item {{ $notification->state == 'unread' ? 'notification-unread' : '' }}">
                    {{-- Conditionally render icon based on notification type or state --}}
                    <div class="notification-icon">
                        @if ($notification->type == 'debt_related')
                            <i class="mdi mdi-cash-multiple"></i>
                        @elseif ($notification->type == 'new_message')
                            <i class="mdi mdi-message-text-outline"></i>
                        @elseif ($notification->type == 'system_alert')
                            <i class="mdi mdi-alert-outline"></i>
                        @else
                            <i class="mdi mdi-bell-outline"></i> {{-- Default notification icon --}}
                        @endif
                    </div>
                    <div class="notification-content">
                        <h6 class="notification-title">{{ $notification->title }}</h6>
                        <p class="notification-text">{{ Str::limit($notification->content, 100) }}</p> {{-- Truncate long content --}}
                    </div>
                    <small class="notification-time">{{ $notification->created_at->diffForHumans() }}</small>
                </a>
                @endforeach
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <a href="{{ route('notifications.index') }}" class="btn btn-primary">Ver todas as Notificações</a>
            </div>
        </div>
    </div>
</div>
@endif

<style>
.modern-card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.modern-card:hover {
    transform: translateY(-2px);
}

.modern-card-header {
    padding: 15px 20px;
    border-radius: 10px 10px 0 0;
    color: white;
    font-weight: 600;
    font-size: 14px;
}

.modern-card-body {
    padding: 20px;
    background: white;
    border-radius: 0 0 10px 10px;
}

.icon-blue-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.icon-green-header { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.icon-orange-header { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
.icon-red-header { background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%); }
.icon-purple-header { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
.icon-dark-green { background: linear-gradient(135deg, #2dd4bf 0%, #0891b2 100%); }

.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    border-radius: 10px 10px 0 0;
}

.quick-stat {
    padding: 20px 0;
}

.quick-stat .icon-lg {
    font-size: 2.5rem;
    margin-bottom: 10px;
}

.notification {
    background: #f8f9fa;
    border-left: 4px solid #007bff;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Dados dos gráficos vindos do controller
const chartData = @json($chartData);
const isAdmin = @json($isAdmin);

// Configuração do gráfico de vendas dos últimos 7 dias
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: chartData.salesLast7Days.labels,
        datasets: [{
            label: 'Receita (MZN)',
            data: chartData.salesLast7Days.data,
            borderColor: '#4facfe',
            backgroundColor: 'rgba(79, 172, 254, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString('pt-MZ') + ' MZN';
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Gráfico de produtos mais vendidos
const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
new Chart(topProductsCtx, {
    type: 'doughnut',
    data: {
        labels: chartData.topProducts.labels,
        datasets: [{
            data: chartData.topProducts.data,
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0',
                '#9966FF'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Gráficos apenas para Admin
if (isAdmin) {
    // Gráfico de vendas por mês
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: chartData.salesByMonth.labels,
            datasets: [{
                label: 'Vendas',
                data: chartData.salesByMonth.data,
                backgroundColor: '#667eea',
                borderColor: '#764ba2',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('pt-MZ') + ' MZN';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Gráfico de gastos por categoria
    const expensesCtx = document.getElementById('expensesChart').getContext('2d');
    new Chart(expensesCtx, {
        type: 'pie',
        data: {
            labels: chartData.expensesByCategory.labels,
            datasets: [{
                data: chartData.expensesByCategory.data,
                backgroundColor: [
                    '#ff6b6b',
                    '#4ecdc4',
                    '#45b7d1',
                    '#96ceb4',
                    '#ffeaa7'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// Modal e manipulação de datas
function isFirstLoginToday() {
    const today = new Date().toISOString().split('T')[0];
    const lastLoginDate = localStorage.getItem('lastLoginDate');
    if (today !== lastLoginDate) {
        localStorage.setItem('lastLoginDate', today);
        return true;
    }
    return false;
}

@if($isAdmin && !$notifications->isEmpty())
if (isFirstLoginToday()) {
    document.addEventListener('DOMContentLoaded', function() {
        new bootstrap.Modal(document.getElementById('notificationModal')).show();
    });
}
@endif

function checkDate() {
    const months = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
    const selectedDate = document.querySelector(".date-value");
    
    if (!selectedDate) return;
    
    let lastValue = selectedDate.value;
    const daily = document.querySelector('.daily-report');
    const monthly = document.querySelector('.monthly-report');
    const weekly = document.querySelector('.weekly-report');

    setInterval(() => {
        if (selectedDate.value !== lastValue) {
            const [day, month, year] = selectedDate.value.split('/');
            const fullDate = `${year}-${month}-${day}`;
            const compactDate = `${year}${month}${day}`;
            const yearMonth = `${year}${month}`;

            daily.textContent = `Relatório do dia ${day} de ${months[month - 2]}`;
            daily.href = `/autoendrick/report/${compactDate}/day`;

            weekly.textContent = `Relatório da semana de ${day} de ${months[month - 2]} de ${year}`;
            weekly.href = `/autoendrick/report/${fullDate}/week`;

            monthly.textContent = `Relatório do mês de ${months[month - 2]}`;
            monthly.href = `/autoendrick/report/${yearMonth}/month`;

            lastValue = selectedDate.value;
        }
    }, 500);
}

// Só executa se for admin
if (isAdmin) {
    checkDate();
}

// Atualizar dados para vendedores a cada 5 minutos
if (!isAdmin) {
    setInterval(function() {
        location.reload();
    }, 300000);
}
</script>

@endsection