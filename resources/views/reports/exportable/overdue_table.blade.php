<table class="table table-bordered table-sm table-hover">
    <tr class="table-dark">
        <th>No.</th>
        <th>Name</th>
        <th>Payment Date</th>
        <th>Total Payment</th>
        <th>Overdue</th>
    </tr>

    @forelse($schedules as $schedule)
        @if(($schedule->payment - $schedule->payments->sum('credit')) > 0.01)
            <tr>
                <td>{{$schedule->loan_relation->borrowers->id ?? 'NIL'}}</td>
                <td>{{$schedule->loan_relation->borrowers->name ?? 'NIL'}}</td>
                <td>{{$schedule->date}}</td>
                <td><a href="{{route('loan.show', $schedule->borrower_product_id)}}#repayment">{{number_format(($schedule->payment - $schedule->payments->sum('credit')), 2)}}</a> </td>
                <td>{{$schedule->date->diffForHumans()}}</td>
            </tr>
        @endif
    @empty
        <tr class="text-center">
            <td colspan="5">No Overdue Yet</td>
        </tr>
    @endforelse

</table>
