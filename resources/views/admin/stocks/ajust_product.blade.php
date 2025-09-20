@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Ajustar Estoque')

@section('content')
<style>
    .card {
        border-radius: 1rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: none;
    }

    .card-body {
        padding: 2rem;
        background: #fdfdfd;
    }

    .form-group label {
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border-radius: 0.5rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #00A550, #007a3d);
        border: none;
        padding: 0.75rem;
        font-size: 1rem;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-primary i {
        font-size: 1.25rem;
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        color: #007a3d;
    }

    .alert {
        border-radius: 0.5rem;
    }
</style>

<div class="col-12 col-md-12">
    @if ($message = Session('success'))
        <div class="alert alert-success">
            <i class="mdi mdi-check-circle-outline me-1"></i> <strong>{{ $message }}</strong>
        </div>
    @elseif ($message = Session('error'))
        <div class="alert alert-danger">
            <i class="mdi mdi-alert-circle-outline me-1"></i> <strong>{{ $message }}</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">
                <i class="mdi mdi-warehouse"></i> Ajustar Produto do Estoque
            </h4>
            <form id="stockForm" method="POST" action="{{ route('stocks.ajustProducts', $productStock->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6 form-group">
                        <label for="quantity"><i class="mdi mdi-numeric"></i> Quantidade de Produtos</label>
                        <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ $productStock->quantity }}" disabled>
                        @error('quantity') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="additionalQuantity"><i class="mdi mdi-plus-box"></i> Quantidade Adicional</label>
                        <input type="number" name="additional_quantity" id="additionalQuantity" class="form-control @error('additional_quantity') is-invalid @enderror" value="0">
                        @error('additional_quantity') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="purchaseUnitaryPrice"><i class="mdi mdi-cash-multiple"></i> Preço de Compra</label>
                        <input type="number" name="purchase_unitary_price" id="purchaseUnitaryPrice" class="form-control @error('purchase_unitary_price') is-invalid @enderror" value="{{ $productStock->purchase_unitary_price }}">
                        @error('purchase_unitary_price') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="saleUnitaryPrice"><i class="mdi mdi-tag-multiple"></i> Preço de Venda</label>
                        <input type="number" name="sale_unitary_price" id="saleUnitaryPrice" class="form-control @error('sale_unitary_price') is-invalid @enderror" value="{{ $productStock->sale_unitary_price }}">
                        @error('sale_unitary_price') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 form-group">
                        <label for="maximium_discount"><i class="mdi mdi-percent"></i> Desconto Máximo</label>
                        <input type="number" name="maximium_discount" id="maximium_discount" class="form-control @error('maximium_discount') is-invalid @enderror" value="{{ $productStock->maximium_discount }}">
                        @error('maximium_discount') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12 form-group">
                        <label for="ajustRasion"><i class="mdi mdi-note-text-outline"></i> Motivo de Reposição</label>
                        <textarea name="description" id="ajustRasion" class="form-control @error('ajust_rasion') is-invalid @enderror" rows="4" placeholder="Descreva o motivo da reposição..."></textarea>
                        @error('ajust_rasion') <div class="text-danger">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="mdi mdi-database-plus"></i> Ajustar Estoque
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
