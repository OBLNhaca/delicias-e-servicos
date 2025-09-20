@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Registar Produto')

@section('content')
<style>
    /* Fonte geral */
    body,
    input,
    textarea,
    button,
    label {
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
        /* max-width: 600px; */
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

<div class="col-12 col-md-12">
    @if($message = Session('success'))
    <div class="alert alert-success">
        <strong>{{ $message }}</strong>
    </div>
    @elseif ($message = Session('error'))
    <div class="alert alert-danger">
        <strong>{{ $message }}</strong>
    </div>
    @endif
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Editar dados do produto</h4>
            <form id="createCategory" class="forms-sample" method="POST" action="{{ route('products.update', $product->id) }}">
                @method('PUT')
                @csrf
                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="form-group">
                            <label for="categoryId">Categoria</label>
                            <select name="category_id" id="categoryId" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            </select>
                            @error('category')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-md-4">
                        <div class="form-group">
                            <label for="productName">Nome da produto</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="productName" name="name" placeholder="Produto" value="{{ $product->name }}">
                            @error('name')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="form-group">
                            <label for="refrence">Referência</label>
                            <input type="text" class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" placeholder="Referência" value="{{ $product->reference }}">
                            @error('reference')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="form-group">
                            <label for="price">Preço unitário</label>
                            <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" placeholder="Preço" value="{{ $product->price }}">
                            @error('price')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-12">
                        <div class="form-group">
                            <label for="description">Descrição</label>
                            <textarea name="description" id="description" placeholder="Descrição" class="form-control" rows="6" cols="10">{{ trim($product->description) }}</textarea>
                            @error('description')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary me-2 form-control">
                    <i class="fa fa-refresh"></i>
                    Actualizar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection