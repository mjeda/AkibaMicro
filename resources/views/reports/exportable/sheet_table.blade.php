<table class="table table-sm">

    <tr class="bg-secondary text-light">
        <th>Assets</th>
    </tr>
    <tr>
        <td>
            <table class="table table-sm">
                <tr>
                    <th>Account</th>
                    <th></th>
                </tr>
                @forelse($accounts->whereIn('category',['Current Asset']) as $account )
                    <tr>
                        <td width="70%">{{$account->name}}</td>
                        <td width="30%">{{number_format($account->balance(), 2)}}</td>
                    </tr>
                @empty
                @endforelse
                <tr class="bg-gray">
                    <td><strong>Totals</strong></td>
                    <td><strong>{{number_format($accounts->whereIn('category',['Current Asset'])->sum(function ($item){
                                                    return $item->balance();
                                                }), 2)}}</strong></td>
                </tr>


            </table>

        </td>
    </tr>
</table>
<table class="table table-sm">

    <tr class="bg-secondary text-light">
        <th>Liability and Equity</th>
    </tr>
    <tr>
        <td>
            <table class="table table-sm">
                <tr>
                    <th>Liability</th>
                    <th></th>
                </tr>
                @forelse($accounts->whereIn('category',['Current Liability']) as $account )
                    <tr>
                        <td width="70%">{{$account->name}}</td>
                        <td width="30%">{{number_format($account->balance(), 2)}}</td>
                    </tr>
                @empty
                @endforelse

                <tr >
                    <td><strong></strong></td>
                    <td><strong>{{number_format($accounts->whereIn('category',['Current Liability'])->sum(function ($item){
                                                    return $item->balance();
                                                }), 2)}}</strong></td>
                </tr>

                <tr>
                    <th>Equity</th>
                    <th></th>
                </tr>
                @forelse($accounts->whereIn('category',[ 'Equity Equity Account']) as $account )
                    <tr>
                        <td width="70%">{{$account->name}}</td>
                        <td width="30%">{{number_format($account->balance(), 2)}}</td>
                    </tr>
                @empty
                @endforelse

                {{-- return--}}
                @forelse($accounts->whereIn('category',[ 'Equity Equity Account']) as $account )
                    <tr>
                        <td width="70%">{{$account->name}}</td>
                        <td width="30%">{{number_format($account->balance(), 2)}}</td>
                    </tr>
                @empty
                @endforelse

                <tr>
                    <td>Calculated Return</td>
                    <td><strong>{{number_format($calculated, 2)
                                               }}</strong></td>
                </tr>

                <tr class="bg-gray">
                    <td><strong>Totals</strong></td>
                    <td><strong>{{number_format($accounts->whereIn('category',['Equity Equity Account', 'Current Liability'])->sum(function ($item) use($calculated){
                                                    return $item->balance()  + $calculated;
                                                }), 2)}}</strong></td>
                </tr>
            </table>
        </td>
    </tr>
</table>
