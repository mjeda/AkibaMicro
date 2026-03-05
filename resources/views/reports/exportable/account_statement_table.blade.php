<table class="table table-bordered table-sm">
    <tr>
        <th>Document No.</th>
        <th>Value Date</th>
        <th>Debit</th>
        <th>Credit</th>
        <th>Balance</th>
    </tr>
    @forelse($entries as $entry)
        <tr>
            <td>{{$entry->document_no}}</td>
            <td>{{$entry->value_date}}</td>
            <td>{{$entry->debit}}</td>
            <td>{{$entry->credit}}</td>
            <td>{{$entry->balance}}</td>
        </tr>
    @empty
    @endforelse

</table>
