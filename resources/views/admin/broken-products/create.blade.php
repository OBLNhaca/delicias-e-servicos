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
    @if ($message = Session('success'))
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
            <h4 class="card-title">Registo das Quebras</h4>
            <form id="createCategory" class="forms-sample" method="POST" action="{{ route('broken-products.store') }}">
                @csrf
                <input name="user_id" value="{{ $user_id }}" hidden>
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="categoryId">Categoria</label>
                            <select id="categoryId"
                                class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Escolha a categoria</option>
                                @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach

                            </select>
                            @error('category')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="product_id">Quebra de Produto</label>
                            <select name="product_id" id="product_id"
                                class="form-select @error('product_id') is-invalid @enderror">
                                <option value="0">Escolha o produto</option>
                                @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                            @error('product_id')
                            <div class="text text-danger">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="quantity">Quantidade</label>
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror"
                                    id="quantity" name="quantity" value="{{ old('quantity') }}"
                                    placeholder="Informe a quantidade das quebras">
                                @error('quantity')
                                <div class="text text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-group">
                                <label for="price">Preço unitário</label>
                                <input type="text" class="form-control @error('price') is-invalid @enderror"
                                    id="price" name="price" placeholder="Preço do produto">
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
                                <textarea name="description" id="description" placeholder="Descrição" class="form-control" rows="6"
                                    cols="10"></textarea>
                                @error('description')
                                <div class="text text-danger">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary me-2 form-control">
                        <i class="fa fa-plus"></i>
                        Registar
                    </button>
            </form>
        </div>
    </div>
</div>

<script>
    const category = document.getElementById('categoryId');
    const product = document.getElementById('product_id');
    category.addEventListener('change', () => {
        const categoryId = category.value;

        document.getElementById('price').value = 0;
        fetch(`/quebras/procurar/${categoryId}`)
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Erro no JS');
                }
                return response.json();
            })
            .then((data) => {
                product.innerHTML = ``;
                data.forEach((item, index) => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.textContent = item.name;
                    product.appendChild(option);
                });

                handleProductSelect()
            })
            .catch((error) => {
                console.log(error)
            });
    })

    function handleProductSelect() {
        const productId = product.value;

        fetch(`/produtos/preco/${productId}`)
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Erro no JS');
                }
                return response.json();
            })
            .then((data) => {
                document.getElementById('price').value = data.price;
            })
            .catch((error) => {
                console.log(error)
            })
    }

    window.addEventListener('load', () => {
        document.getElementById('price').value = '';
    })
    product.addEventListener('change', handleProductSelect());
</script>

@endsection