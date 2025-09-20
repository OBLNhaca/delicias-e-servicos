@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Editar Categoria')

@section('content')

<style>
    /* Fonte geral */
    body, input, textarea, button, label {
        font-family: 'Inter', sans-serif;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    label {
        font-weight: 600;
        color: #444;
        display: block;
        margin-bottom: 0.5rem;
    }

    input.form-control,
    textarea.form-control {
        border-radius: 0.4rem;
        border: 1.5px solid #ced4da;
        padding: 0.6rem 0.8rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        width: 100%;
    }

    input.form-control:focus,
    textarea.form-control:focus {
        outline: none;
        border-color: #6610f2;
        box-shadow: 0 0 8px rgba(102, 16, 242, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #6f42c1, #6610f2);
        border: none;
        font-weight: 600;
        padding: 0.55rem 1.2rem;
        font-size: 1.1rem;
        border-radius: 0.45rem;
        width: 100%;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a379f, #520ecc);
        box-shadow: 0 6px 12px rgba(82, 14, 204, 0.45);
    }

    .text-danger {
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }

    .card {
        border-radius: 0.6rem;
        box-shadow: 0 6px 18px rgb(0 0 0 / 0.08);
        padding: 2rem;
        max-width: 600px;
        margin: 2rem auto;
        background: #fff;
    }

    .card-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #222;
        margin-bottom: 1.5rem;
    }
</style>

<div class="card">
    @if($message = Session('success'))
    <div class="alert alert-success">
        <strong>{{ $message }}</strong>
    </div>
    @elseif ($message = Session('error'))
    <div class="alert alert-danger">
        <strong>{{ $message }}</strong>
    </div>
    @endif

    <h4 class="card-title">Editar dados da categoria</h4>

    <form id="editCategory" method="POST" action="{{ route('categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="categoryName">Nome da categoria</label>
            <input
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                id="categoryName"
                name="name"
                placeholder="Nome da categoria"
                value="{{ old('name', $category->name) }}"
                required
            >
            @error('name')
            <div class="text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea
                name="description"
                id="description"
                placeholder="Descrição detalhada da categoria"
                class="form-control @error('description') is-invalid @enderror"
                rows="6"
                required
            >{{ old('description', trim($category->description)) }}</textarea>
            @error('description')
            <div class="text text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Atualizar Categoria</button>
    </form>
</div>

@endsection
