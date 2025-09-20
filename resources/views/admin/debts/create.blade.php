@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Registar Produto')

@section('content')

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
            <h4 class="card-title">Registo de Produtos e serviços</h4>
            <form id="createCategory" class="forms-sample" method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="categoryId">Categoria</label>
                            <select name="category_id" id="categoryId" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Escolha a categoria</option>
                                @foreach($categories as $category)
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
                            <label for="type" class="form-label">Serviço ou produto?</label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                                <option value="">Escolha o tipo</option>
                                <option value="product">Produto</option>
                                <option value="service">Serviço</option>
                            </select>
                            @error('type')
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
                            <label for="productName">Nome da produto ou serviço</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="productName" name="name" placeholder="Produto/serviço" value="{{ old('name') }}">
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
                            <input type="text" class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" placeholder="Referência" value="{{ old('reference') }}">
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
                            <input type="text" class="form-control @error('price') is-invalid @enderror" id="price" name="price" placeholder="Preço" value="{{ old('price') }}">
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
                            <textarea name="description" id="description" placeholder="Descrição" class="form-control" rows="6" cols="10">
                            {{ trim(old('description') )}}
                            </textarea>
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
@endsection
