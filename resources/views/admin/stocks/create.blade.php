@extends('layouts.admin.app')
@section('title', 'Delícias e Serviços - Registar Estoque')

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
            <h4 class="card-title">Registo do Estoque</h4>
            <form id="stockForm" method="POST" action="{{ route('stocks.store') }}">
                @csrf
                <div class="row">
                    <div class="col-12 col-md-12 mb-3 form-group">
                        <label for="aquisitionDate">Data da Aquisição</label>
                        <input type="date" name="aquisition_date" id="aquisitionDate" class="form-control @error('aquisition_date') is-invalid @enderror">
                        @error('aquisition_date')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- <div class="col-12 col-md-6 mb-3 form-group">
                        <label for="aquisitionValue" class="form-label">Valor da Aquisição</label>
                        <input type="text" name="aquisition_value" id="aquisitionValue" class="form-control @error('aquisition_value') is-invalid @enderror" placeholder="Valor da aquisição">
                        @error('aquisition_value')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div> --}}

                    <div class="col-12 col-md-12 form-group">
                        <label for="description">Descrição</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="Descrição"></textarea>
                        @error('description')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addProductsToStock">
                    <i class="fa fa-plus"></i> Adicionar Produtos ao Estoque
                </button>

                <!-- Tabela para exibir produtos selecionados -->
                <div class="table-responsive mt-4">
                    <h5>Produtos Selecionados</h5>
                    <table class="table table-striped table-bordered" id="selectedProductsTable">
                        <thead>
                            <tr>
                                <th>Nome do Produto</th>
                                <th>Quantidade</th>
                                <th>Unidade de Medida</th>
                                <th>Preço de Compra</th>
                                <th>Preço de Venda</th>
                                <th>Desconto Máximo</th>
                                <th>Data de validade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Os produtos selecionados serão adicionados aqui via JavaScript -->
                        </tbody>
                    </table>
                </div>

                <input type="hidden" id="selectedProducts" name="selected_products"> <!-- Campo oculto para produtos selecionados -->
                <button type="submit" class="btn btn-success mt-3">Salvar Estoque</button>
            </form>
        </div>
    </div>

    <!-- Modal para adicionar produtos ao estoque -->
    <div class="modal fade" id="addProductsToStock" aria-labelledby="addProductsToStockLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="addProductsToStockLabel">Adicionar Produtos ao Estoque</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="card">
                        <div class="card-header d-flex justify-content-end">
                            <button type="button" class="btn btn-warning btn-sm" id="saveSelectedProductsButton" data-bs-dismiss="modal">Salvar Produtos Selecionados</button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nome do Produto</th>
                                            <th>Quantidade</th>
                                            <th>Unidade de Medida</th>
                                            <th>Preço de Compra</th>
                                            <th>Preço de Venda</th>
                                            <th>Desconto Máximo</th>
                                            <th>Data de validade</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $product)
                                        <tr>
                                            <td>{{ $product->id }}</td>
                                            <td>{{ $product->name }}</td>
                                            <td><input type="number" name="quantity[]" id="quantity_{{ $product->id }}" class="form-control form-control-sm"></td>
                                            <td>
                                                <select name="unity_of_measurement[]" id="unityOfMesurament_{{ $product->id }}" class="form-select">
                                                    <option value="unidade">Unidades</option>
                                                    <option value="kg">Kg's</option>
                                                </select>
                                            </td>
                                            <td><input type="text" name="purchase_unitary_price[]" id="purchaseUnitaryPrice_{{ $product->id }}" class="form-control form-control-sm"></td>
                                            <td><input type="text" name="sale_unitary_price[]" id="saleUnitaryPrice_{{ $product->id }}" class="form-control form-control-sm"></td>
                                            <td>
                                                <input type="number" name="discount[]" id="discount_{{ $product->id }}" min="0" class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <input type="date" name="expire_date[]" id="expire_date_{{ $product->id }}" class="form-control form-control-sm">
                                            </td>
                                            <td>
                                                <label class="d-flex justify-content-center align-items-center gap-2">
                                                    <input type="checkbox" name="add_product[]" id="addProduct_{{ $product->id }}" class="form-check-input" value="{{ $product->id }}">
                                                    <span class="badge badge-warning">Adicionar</span>
                                                </label>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para capturar produtos ao clicar no botão 'Salvar Produtos Selecionados' -->
<script>
    document.getElementById('saveSelectedProductsButton').addEventListener('click', function () {
        const selectedProducts = [];
        const selectedProductsTableBody = document.querySelector('#selectedProductsTable tbody');
        selectedProductsTableBody.innerHTML = ''; // Limpar tabela antes de adicionar novos produtos

        document.querySelectorAll('input[name="add_product[]"]:checked').forEach(checkbox => {
            const productId = checkbox.value;
            const product = {
                product_id: productId,
                name: checkbox.closest('tr').querySelector('td:nth-child(2)').textContent,
                quantity: document.getElementById(`quantity_${productId}`).value,
                unity_of_measurement: document.getElementById(`unityOfMesurament_${productId}`).value,
                purchase_unitary_price: document.getElementById(`purchaseUnitaryPrice_${productId}`).value,
                sale_unitary_price: document.getElementById(`saleUnitaryPrice_${productId}`).value,
                maximium_discount: document.getElementById(`discount_${productId}`).value,
                expire_date: document.getElementById(`expire_date_${productId}`).value,
            };
            selectedProducts.push(product);

            // Adicionar o produto à tabela
            const row = `
                <tr>
                    <td>${product.name}</td>
                    <td>${product.quantity}</td>
                    <td>${product.unity_of_measurement}</td>
                    <td>${product.purchase_unitary_price}</td>
                    <td>${product.sale_unitary_price}</td>
                    <td>${product.maximium_discount}</td>
                    <td>${product.expire_date}</td>
                </tr>
            `;
            selectedProductsTableBody.insertAdjacentHTML('beforeend', row);
        });

        // Armazenar os produtos selecionados no campo oculto
        document.getElementById('selectedProducts').value = JSON.stringify(selectedProducts);
    });
</script>

@endsection
