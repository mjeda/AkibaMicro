@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <form class="row mt-4">

            @can('manage users')
                <div class="mb-3 col-md-4">
                    <label for="user_id" >User</label>

                    <select name="user_id" id="user_id" class="form-control">
                        @forelse($users as $user)
                            <option value="{{$user->id}}">{{$user->username}}</option>
                        @empty
                        @endforelse
                    </select>
                </div>
            @endcan

            <div class="mb-3 col-md-4">
                <label for="starting_date" >Date</label>
                <input type="date" value="{{request('ending_date')}}" name="ending_date" class="form-control" id="starting_date" >
            </div>

            <div class="mb-3 col-md-3 mt-3">
                <button type="submit" class="btn btn-primary waves-effect waves-light">Run</button>
                <a href="#" onclick="printElement('#printer')" class="btn btn-success"><i class="fa fa-print"></i> Print </a>
            </div>


        </form>

        <div id="printer">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box page-title-box-alt">
                        <h4 class="page-title">Today's {{$selected_user->name}}  Collection</h4>
                        <h5>Dated at : {{request('ending_date')}}</h5>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Form row -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h3>Cash: {{number_format($entries->sum('debit'))}}</h3>
                        </div> <!-- end card-body -->
                    </div> <!-- end card-->
                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>

    </div>
@endsection
