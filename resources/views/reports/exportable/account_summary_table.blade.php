<table class="table table-bordered table-sm table-hover">
    <tr class="table-dark">
        <th>Accounts</th>
        <td align="right"><strong>Debit</strong></td>
        <td align="right"><strong>Credit</strong></td>
        <td align="right"><strong>Balance</strong></td>
    </tr>
    <tr>
        <td colspan="4"><strong><u>Current Asset & Expenses Accounts</u></strong></td>
    </tr>
    @forelse($accounts->whereIn('category',['Current Asset', 'Expenses Account']) as $account )
        <tr>
            <td width="30%">{{$account->name}}</td>
            <td width="20%" align="right">{{number_format($account->transctions->sum('debit'), 2)}}</td>
            <td width="20%" align="right">{{number_format($account->transctions->sum('credit'), 2)}}</td>
            <td width="30%" align="right"><strong><u>{{number_format($account->balance(), 2)}}</u></strong></td>
        </tr>
    @empty
    @endforelse
    <tr>
        <td colspan="4"><strong><u>Equity, Current Liability & Incomes Accounts</u></strong></td>
    </tr>
    @forelse($accounts->whereIn('category',['Equity Equity Account', 'Current Liability', 'Income Account']) as $account )
        <tr>
            <td width="30%">{{$account->name}}</td>
            <td width="20%" align="right">{{number_format($account->transctions->sum('debit'), 2)}}</td>
            <td width="20%" align="right">{{number_format($account->transctions->sum('credit'), 2)}}</td>
            <td width="30%" align="right"><strong><u>{{number_format($account->balance(), 2)}}</u></strong></td>
        </tr>
    @empty
    @endforelse
</table>
