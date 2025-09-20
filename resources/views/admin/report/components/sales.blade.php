<table>
    <thead>
        <tr>
            <th>Produto/Serviço</th>
            <th>Preço Unitário</th>
            <th>Quantidade</th>
            <th>Valor Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($product_sales as $ps)
        <tr>
            <td>{{ $ps->name }}</td>
            <td>{{ $ps->price }}</td>
            <td>{{ $ps->total_quantity }}</td>
            <td>{{ $ps->total_value }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
