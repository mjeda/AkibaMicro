<table class="table table-bordered table-sm table-hover">
    <tr class="table-dark">
        <th>No.</th>
        <th>Name</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Accounts</th>
    </tr>
    @forelse($borrowers as $borrower)
        <tr>
            <td>{{$borrower->id}}</td>
            <td><a href="{{route('borrower.show', $borrower->id)}}" class="text-dark bold">{{$borrower->name}}</a></td>
            <td>{{$borrower->address}}</td>
            <td>{{$borrower->phone1}}</td>
            <td class="p-0">
                <table class="table table-sm table-bordered m-0">
                    <tr>
                        @forelse($borrower->accounts as $account)
                            <td>
                                <strong><u>{{$account->products->name}}</u></strong>
                                <p>{{number_format($account->balance(), 2)}}</p>
                            </td>
                        @empty
                        @endforelse
                    </tr>
                </table>
            </td>
        </tr>
    @empty
    @endforelse
</table>
