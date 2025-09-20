<table>
    <thead>
        <tr>
            <th>Credor</th>
            <th>Devedor</th>
            <th>Descricao</th>
            <th>Pago</th>
            <th>Valor Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($debts as $debt)
        <tr>
            <td>{{$debt->user_name}}</td>
            <td>{{ $debt->enterprise_name }}</td>
            <td>{{ $debt->description }}</td>
            <td>{{ $debt->paid === 1 ? 'Sim' : 'Não' }}</td>
            <td>{{ $debt->value }} MZN</td>
        </tr>
        @endforeach
    </tbody>
</table>
