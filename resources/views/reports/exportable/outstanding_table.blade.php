<table class="table table-bordered table-sm table-hover">
    <tr class="table-dark">
        <th>No.</th>
        <th>Name</th>
        <th>Original Loan</th>
        <th>Rate</th>
        <th>Terms (Months)</th>
        <th>Outstanding</th>
    </tr>

    @forelse($accounts as $account)
        @if($account->balance() > 0)
            <tr>
                <td>{{$account->borrowers->id}}</td>
                <td>{{$account->borrowers->name}}</td>
                <td>{{number_format($account->application->loan_amount, 2)}}</td>
                <td>{{$account->application->loan_rate}}</td>
                <td>{{$account->application->loan_term}}</td>
                <td>{{number_format($account->balance(), 2)}}</td>
            </tr>
        @endif
    @empty
    @endforelse

</table>
