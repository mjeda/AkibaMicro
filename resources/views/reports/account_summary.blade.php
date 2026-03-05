@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Account Summary</h4>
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

                        <div id="printer">
                            @include('reports.exportable.account_summary_table')
                        </div>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row -->


    </div>
@endsection
