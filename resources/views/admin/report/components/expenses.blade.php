<table>
    <thead>
        <tr>
            <th>Despesa</th>
            <th>Descrição</th>
            <th>Valor Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($expenses as $expense)
        <tr>
            <td>{{ $expense->expense_type }}</td>
            <td>{{ $expense->description }}</td>
            <td>{{ $expense->value }} MZN</td>
        </tr>
        @endforeach
    </tbody>
</table>
