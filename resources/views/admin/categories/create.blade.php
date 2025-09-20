@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Registar Categoria')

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

<div class="col-12 col-md-8 col-lg-7 mx-auto">
    @if($message = Session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ $message }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @elseif ($message = Session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>{{ $message }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <h4 class="card-title text-start">Registo de Categoria</h4>
            <form id="createCategory" method="POST" action="{{ route('categories.store') }}">
                @csrf

                <div class="form-group">
                    <label for="categoryName" class="form-label">Nome da Categoria</label>
                    <input
                        type="text"
                        class="form-control @error('name') is-invalid @enderror"
                        id="categoryName"
                        name="name"
                        placeholder="Insira o nome da categoria"
                        value="{{ old('name') }}"
                        autocomplete="off"
                    >
                    @error('name')
                        <div class="invalid-feedback">
                            <i class="mdi mdi-alert-circle-outline"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Descrição</label>
                    <textarea
                        id="description"
                        name="description"
                        placeholder="Descreva a categoria"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="6"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">
                            <i class="mdi mdi-alert-circle-outline"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- <div class="d-flex justify-content-center mt-4"> -->
                    <button type="submit" class="btn btn-primary px-5">Registar</button>
                <!-- </div> -->

            </form>
        </div>
    </div>
</div>

@endsection
