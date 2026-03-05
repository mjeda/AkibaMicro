<table class="table table-bordered table-sm table-hover">
    <tr class="table-dark">
        <th>Account</th>
        <th>Debit</th>
        <th>Credit</th>
    </tr>
    @forelse($accounts->whereIn('category',['Current Asset', 'Expenses Account']) as $account )
        <tr>
            <td width="70%">{{$account->name}}</td>
            <td width="30%">{{number_format($account->balance(), 2)}}</td>
            <td></td>
        </tr>
    @empty
    @endforelse

    @forelse($accounts->whereIn('category',['Equity', 'Current Liability', 'Income Account']) as $account )
        <tr>
            <td width="70%">{{$account->name}}</td>
            <td></td>
            <td width="30%">{{number_format($account->balance(), 2)}}</td>
        </tr>
    @empty
    @endforelse

    <tr>
        <td></td>
        <td><strong><u>{{number_format($accounts->whereIn('category',['Current Asset', 'Expenses Account'])->sum(function ($item){
                                                    return $item->balance();
                                                }), 2)}}</u></strong></td>
        <td><strong><u>{{number_format($accounts->whereIn('category',['Equity Account', 'Current Liability', 'Income Account'])->sum(function ($item){
                                                    return $item->balance();
                                                }), 2)}}</u></strong></td>
    </tr>
</table>
