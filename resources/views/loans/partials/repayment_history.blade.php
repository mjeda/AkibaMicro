<table class="table table-bordered table-hover table-sm mb-0">
    <thead class="table-dark">
    <tr>
        <th>Doc. No.</th>
        <th>Value Date</th>
        <th>Post Date</th>
        <th>Amount</th>
        <th>Method</th>
        <th>Memo</th>
        <th>User</th>
        <th>Branch</th>
        <th></th>
    </tr>
    </thead>
    <tbody>
    @forelse ($entries as $entry)
        <tr>
            <td>{{$entry->document_no}}</td>
            <td>{{$entry->value_date}}</td>
            <td>{{$entry->created_at}}</td>
            <td>{{$entry->credit}}</td>
            <td>{{$entry->pair->ledger->name}}</td>
            <td>{{$entry->description}}</td>
            <td>{{$entry->user->name}}</td>
            <td>{{$entry->branch->name}}</td>
            <td>
                <a href="{{route('loan.repayment.receipt', $entry->id)}}" target="_blank" class="btn btn-outline-info  btn-xs">
                    <i class="fa fa-receipt"></i> Receipt</a>
            </td>
        </tr>
    @empty
        <tr >
            <td colspan="9" class="text-danger text-center">No content added</td>
        </tr>
    @endforelse
    </tbody>
</table>
