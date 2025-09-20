@extends('layouts.admin.app')
@section('title', 'Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-sm-12">
            <div class="home-tab">
                <div class="d-sm-flex align-items-center justify-content-between border-bottom">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active ps-0" id="home-tab" data-bs-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">Resumo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link ps-2" id="home-tab" data-bs-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">Despesas</a>
                        </li>
                    </ul>
                    <div>
                        <div class="btn-wrapper">
                            <a href="{{ route('report', ['date' => \Carbon\Carbon::now()->format('Ym')]) }}" target="_blank" class="btn btn-otline-dark"><i class="icon-printer"></i>Print</a>
                        </div>
                    </div>
                </div>
                <div class="tab-content tab-content-basic">
                    <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview">
                        <div class="row">
                            <div class="col-12 col-md-4 mb-4">
                                <div class="card card-info">
                                    <div class="card-body">
                                        <i class="menu-icon mdi mdi-currency-usd"></i>
                                        <div class="mb-3">Valor do Estoque</div>
                                        <span>{{ number_format($stock->aquisition_value ?? 0, 2, ',', '.') }} MZN</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 mb-4">
                                <div class="card card-info">
                                    <div class="card-body">
                                        <i class="menu-icon mdi mdi-currency-usd"></i>
                                        <div class="mb-3">Receita Actual Obtida</div>
                                        <span>{{ number_format($stock->obtained_value ?? 0, 2, ',', '.') }} MZN</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 mb-4">
                                <div class="card card-info">
                                    <div class="card-body">
                                        <i class="menu-icon mdi mdi-currency-usd"></i>
                                        <div class="mb-3">Saldo Actual</div>
                                        <span>{{ number_format(($stock->obtained_value ?? 0 - ($stock->aquisition_value ?? 0) - $expenseValue), 2, ',', '.') }} MZN</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 mb-4">
                                <div class="card card-info">
                                    <div class="card-body">
                                        <i class="menu-icon mdi mdi-basket"></i>
                                        <div class="mb-3">Lucros Estimados</div>
                                        <span>{{ number_format($stock->estimated_profit ?? 0, 2, ',', '.') }} MZN</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 mb-4">
                                <div class="card card-info">
                                    <div class="card-body">
                                        <i class="menu-icon mdi mdi-basket"></i>
                                        <div class="mb-3">Lucro real</div>
                                        <span>{{ number_format(($stock->estimated_profit ?? 0 - $expenseValue), 2, ',', '.') }} MZN</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @if (!$notifications)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var modalElement = document.getElementById('notificationModal');
                var modal = new bootstrap.Modal(modalElement);
                modal.show();
            });
        </script>
        <div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="width: 650px !important;">
                <div class="modal-content">
                    <div class="modal-header modal-title">
                        <h3 class="modal-title" id="notificationModalLabel" style="text-transform: uppercase;">Notificações</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @foreach ($notifications as $notification)
                            <div class="notification"><a href=""><strong>{{ $notification->title }}:</strong> {{ $notification->content }}</a></div>
                        @endforeach
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <a href="{{ route('notifications.index') }}" class="btn btn-primary" id="">Ver</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
