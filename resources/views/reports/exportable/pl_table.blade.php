<table class="table table-sm">

    <tr>
        <th>Incomes</th>
    </tr>
    <tr>
        <td>
            <table class="table table-sm table-hover">
                <tr>
                    <th>Account</th>
                    <th></th>
                </tr>
                @forelse($accounts->whereIn('category',['Income Account']) as $account )
                    <tr>
                        <td width="70%">{{$account->name}}</td>
                        <td width="30%">{{number_format($account->balance(), 2)}}</td>
                    </tr>
                @empty
                @endforelse
                <tr>
                    <td><strong></strong></td>
                    <td><strong><u>{{number_format($accounts->whereIn('category',['Income Account'])->sum(function ($item){
                                                    return $item->balance();
                                                }), 2)}}</u></strong></td>
                </tr>


            </table>

        </td>
    </tr>
</table>
<table class="table table-sm ">

    <tr>
        <th>Expenditures</th>
    </tr>
    <tr>
        <td>
            <table class="table table-sm table-hover">
                <tr>
                    <th>Account</th>
                    <th></th>
                </tr>
                @forelse($accounts->whereIn('category',['Expenses Account']) as $account )
                    <tr>
                        <td width="70%">{{$account->name}}</td>
                        <td width="30%">{{number_format($account->balance(), 2)}}</td>
                    </tr>
                @empty
                @endforelse

                <tr>
                    <td><strong></strong></td>
                    <td><strong><u>{{number_format($accounts->whereIn('category',[ 'Expenses Account'])->sum(function ($item){
                                                    return $item->balance();
                                                }), 2)}}</u></strong></td>
                </tr>
            </table>
        </td>
    </tr>
</table>
<table class="table table-sm">

    <tr>
        <th>Net Surplus/ Deficit</th>
    </tr>
    <tr>
        <td>
            <table class="table table-sm">

                <tr>
                    <td width="70%"></td>
                    <td width="30%"><strong><u>
                                {{number_format(
$accounts->whereIn('category',['Income Account'])->sum(function ($item){
                            return $item->balance();
                        })
- $accounts->whereIn('category',[ 'Expenses Account'])->sum(function ($item){
                            return $item->balance();
                        })


, 2)}}
                            </u></strong>

                    </td>
                </tr>


            </table>
        </td>
    </tr>
</table>
