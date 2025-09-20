@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Notificações')

@section('content')
@role('admin')
<div class="card p-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Notificações</h5>
        <a href="/dashboard" class="btn btn-warning btn-sm rounded-0 d-flex align-items-center">
            <i class="mdi mdi-view-dashboard me-1"></i> Dashboard
        </a>
    </div>
    <div class="card-body">
        @if($notifications->isEmpty())
            <div class="alert alert-info" role="alert">
                <i class="mdi mdi-information-outline me-2"></i> Não há novas notificações no momento.
            </div>
        @else
            <div class="list-group">
                @foreach($notifications as $notification)
                    <div class="list-group-item list-group-item-action @if($notification->state == 'unread') list-group-item-light @endif mb-2 rounded-2 shadow-sm">
                        <div class="d-flex w-100 justify-content-between">
                            <h5 class="mb-1 d-flex align-items-center">
                                @if($notification->state == 'unread')
                                    <i class="mdi mdi-bell-badge text-primary me-2 animated-bell"></i>
                                @else
                                    <i class="mdi mdi-bell-check text-success me-2"></i>
                                @endif
                                {{ $notification->title }}
                            </h5>
                            <small class="text-muted">
                                <i class="mdi mdi-clock-outline me-1"></i> {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <p class="mb-1 text-muted">{{ Str::limit($notification->content, 100) }}</p>
                        <small class="text-muted d-block mb-2">
                            <i class="mdi mdi-calendar-range me-1"></i> {{ $notification->created_at->format('d/m/Y H:i') }}
                        </small>

                        <div class="d-flex justify-content-end mt-2">
                            <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                                @method('DELETE')
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm rounded-1 me-2" onclick="return confirm('Tem certeza que deseja excluir esta notificação?')">
                                    <i class="mdi mdi-delete-outline me-1"></i> Excluir
                                </button>
                            </form>
                            <a href="{{ route('notifications.show', $notification->id) }}" class="btn btn-success btn-sm rounded-1">
                                <i class="mdi mdi-eye-outline me-1"></i> Detalhes
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endrole
@endsection

@push('styles')
<style>
    .animated-bell {
        animation: bell-ring 1.5s ease-in-out infinite;
    }

    @keyframes bell-ring {
        0% { transform: rotate(0); }
        10% { transform: rotate(15deg); }
        20% { transform: rotate(-15deg); }
        30% { transform: rotate(15deg); }
        40% { transform: rotate(-15deg); }
        50% { transform: rotate(0); }
        100% { transform: rotate(0); }
    }
</style>
@endpush