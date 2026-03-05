@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Collection Summary
                    </h4>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form class="row float-end mb-2">

                            @can('manage users')
                                <div class="col">
                                    <label for="user_id" >User</label>
                                </div>
                                <div class="col">
                                    <select name="user_id" id="user_id" class="form-control">
                                        @forelse($users as $user)
                                            <option value="{{$user->id}}">{{$user->username}}</option>
                                        @empty
                                        @endforelse
                                    </select>
                                </div>
                            @endcan

                            <div class="col">
                                <label for="starting_date" >Starting Date</label>
                            </div>
                            <div class="col">
                                <input type="date" value="{{request('starting_date')}}" name="starting_date" class="form-control" id="starting_date" >
                            </div>

                            <div class="col">
                                <label for="ending_date" >Ending Date</label>
                            </div>
                            <div class="col">
                                <input type="date" value="{{request('ending_date')}}" name="ending_date" class="form-control" id="ending_date" >
                            </div>
                            <div class="col">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Run</button>
                            </div>
                        </form>

                            <a href="{{ request()->fullUrlWithQuery(['export' => 'true']) }}" class="btn btn-success btn-sm"><i class="fa fa-file-excel"></i> Export</a>
                            <a href="#" class="btn btn-secondary btn-sm" onclick="printElement('#printer')"><i class="fa fa-print"></i> Print</a>


                            <p>User: {{$selected_user->name}} Records from {{request('starting_date')}} to {{request('ending_date')}}</p>

                        <div id="printer">
                            <table class="table table-bordered table-sm table-hover">
                                <tr class="table-dark">
                                    <th>Accounts</th>
                                    <td align="right"><strong>Collection</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="4"><strong><u>Cash Accounts</u></strong></td>
                                </tr>
                                @forelse($accounts->whereIn('category',['Current Asset']) as $account )
                                    @if($account->group == 'Cash' && $account->transctions->sum('debit') > 0)
                                        <tr>
                                            <td width="30%">{{$account->name}}</td>
                                            <td width="20%" align="right">{{number_format($account->transctions->sum('debit'), 2)}}</td>
                                        </tr>
                                    @endif
                                @empty
                                @endforelse
                                <tr>
                                    <td colspan="4"><strong><u>Collection Breakdown</u></strong></td>
                                </tr>
                                @forelse($accounts->whereIn('category',['Current Asset', 'Current Liability', 'Income Account']) as $account )
                                    @if($account->transctions->sum('credit') > 0)
                                        @if($account->group != 'Cash' && $account->group != 'Loan' && $account->group != 'Bank')
                                            <tr>
                                                <td width="30%">{{$account->name}}</td>
                                                <td width="20%" align="right">{{number_format($account->transctions->sum('credit'), 2)}}</td>
                                            </tr>
                                        @endif

                                        @if($account->group == 'Loan')
                                            <tr>
                                                <td width="30%">{{$account->name}}</td>
                                                <td width="20%" align="right">{{number_format($account->transctions->sum('credit'), 2)}}</td>
                                            </tr>
                                        @endif
                                    @endif
                                @empty
                                @endforelse
                            </table>
                        </div>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
