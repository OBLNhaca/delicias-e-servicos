
<table>
    <thead>
        <tr>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Preço unitário</th>
            <th>Preço Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($broken_products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->quantity }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->price*$product->quantity }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
