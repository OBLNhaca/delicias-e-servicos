@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Detalhes da Categoria')

@section('content')

<style>
    .card {
        border-radius: 0.8rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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
        text-align: center;
        letter-spacing: 0.03em;
    }

    .category-body {
        padding: 2rem 2.5rem;
        background-color: #fff;
    }

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 0.8rem;
        font-size: 1.1rem;
    }

    .table td {
        padding: 0.8rem 1.2rem;
        vertical-align: middle;
        background: #f8f9fa;
        border-radius: 0.5rem;
        color: #444;
        box-shadow: inset 0 0 5px rgba(0,0,0,0.03);
    }

    .table tr td:first-child {
        font-weight: 600;
        color: #00A550;
        width: 35%;
        background: linear-gradient(135deg, #d4f0d8, #b1ddb3);
    }

    .table tr td:last-child {
        background: #fff;
        color: #333;
        box-shadow: none;
    }

    /* Data format styling */
    .created-date {
        font-style: italic;
        color: #666;
        font-size: 0.95rem;
    }
</style>

<div class="card">
    <div class="card-header">
        Detalhes da Categoria: {{ $category->name }}
    </div>
    <div class="category-body">
        <div class="table-responsive">
            <table class="table">
                <tr>
                    <td>Nome da Categoria</td>
                    <td>{{ $category->name }}</td>
                </tr>
                <tr>
                    <td>Descrição</td>
                    <td>{{ $category->description ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Data de Registo</td>
                    <td><span class="created-date">{{ $category->created_at->format('d/m/Y H:i') }}</span></td>
                </tr>
            </table>
        </div>
    </div>
</div>

@endsection
