@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box page-title-box-alt">
                <h4 class="page-title">Borrower Profile</h4>
            </div>
        </div>
    </div>
    <!-- end page title -->


    <div class="row">
        <div class="col-sm-8">
            <div class="card">
                <!--Tabs -->
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab">
                        <li class="nav-item">
                            <a href="#home" data-bs-toggle="tab" aria-expanded="false" class="nav-link active">
                               History
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#products" data-bs-toggle="tab" aria-expanded="true" class="nav-link">
                                Products
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#loans" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                Loans
                            </a>
                        </li>


                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="home">
                            <div class="table-responsive">
                                <table class="table mb-0 table-sm table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Value Date</th>
                                        <th>Amount</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>User</th>
                                        <th>Branch</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php $holder = null @endphp

                                    @forelse($entries as $entry)

                                        @if($holder == $entry->document_no)
                                            @if($entry->debit > 0)
                                                <td>{{$entry->ledger->name}}</td>
                                                <td>{{$entry->pair_all->ledger->name}}</td>
                                            @else
                                                <td>{{$entry->pair_all->ledger->name}}</td>
                                                <td>{{$entry->ledger->name}}</td>
                                            @endif
                                            <td>{{$entry->user->name}}</td>
                                            <td>{{$entry->branch->name}}</td>
                                            </tr>
                                        @else
                                            @php $holder = $entry->document_no @endphp
                                            <tr>
                                                <td>{{$entry->document_no}}</td>
                                                <td>{{$entry->value_date}}</td>
                                                <td>{{$entry->debit > 0 ?$entry->debit: $entry->credit}}</td>
                                        @endif
                                    @empty
                                     <tr>
                                         <td colspan="7" class="text-center">No history</td>
                                     </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane show" id="products">
                            <a href="#" class="btn btn-primary btn-sm"  data-bs-toggle="modal" data-bs-target="#addProduct">Add Product</a>

                                <table class="table  mb-0 table-hover table-sm">
                                    <tr>
                                        <th>Account Number</th>
                                        <th>Product Name</th>
                                        <th>Balance</th>
                                        <th>Action</th>
                                    </tr>

                                    <tbody>
                                    @forelse($accounts as $account)
                                    <tr>
                                        <td>{{$account->id}}</td>
                                        <td>{{$account->products->name}}</td>
                                        <td>{{number_format($account->transactions->sum('credit') - $account->transactions->sum('debit'), 2)}}</td>
                                        <td>
                                            <div class="dropdown open">
                                                <a href="#" class="btn btn-success rounded-pill waves-effect waves-light btn-xs addTransaction"
                                                   data-bs-toggle="modal" data-bs-target="#addTransaction"  data-relation = "{{$account->id}}" data-account="{{$account->products->account_id}}">
                                                    <i class="fa fa-money-bill"></i> Post</a>


                                                <a href="#" class="btn btn-info rounded-pill waves-effect waves-light btn-xs" id="topnav-components" role="button"
                                                   data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fa fa-ellipsis-v"></i> More</a>

                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="topnav-components">
                                                    <a href="#" data-relation="{{$account->id}}" data-bs-toggle="modal" data-bs-target="#transactionHistory"   class="dropdown-item text-success transactions">
                                                        <i class="fa fa-list"></i> Transactions
                                                    </a>

                                                    <a href="{{route('reports.account_statement', [$account->products->account_id, $account->id])}}" class="dropdown-item text-success">
                                                        <i class="fa fa-receipt"></i> Statement
                                                    </a>

                                                   <hr/>
                                                    <a href="#" class="dropdown-item text-warning">
                                                        <i class="fa fa-door-closed"></i> Close
                                                    </a>

                                                    <a href="#" class="dropdown-item text-danger">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </a>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No records</td>
                                        </tr>
                                    @endforelse

                                    </tbody>
                                </table>

                        </div>
                        <div class="tab-pane show" id="loans">
                            <a href="{{route('loan.create', [$borrower->id, 'view' => 'edit'])}}" class="btn btn-primary btn-sm"
                               onclick="return confirm('Are you sure you need to create new application')" >Create loan application</a>

                                <table class="table  mb-0 table-hover table-sm">
                                    <tr>
                                        <th>Account Number</th>
                                        <th>Loan Type</th>
                                        <th>Balance</th>
                                        <th>Action</th>
                                    </tr>

                                    <tbody>
                                       @forelse($loans as $loan)
                                           <tr>
                                               <td>{{$loan->id}}</td>
                                               <td>{{$loan->products->name}}</td>
                                               <td>{{number_format(($loan->transactions->sum('debit') - $loan->transactions->sum('credit')) + $loan->interest_balance($loan->application->method) , 2)}}</td>

                                               <td>
                                                   <a href="{{route('loan.show', $loan->id)}}" class="btn btn-success rounded-pill waves-effect waves-light btn-xs">
                                                       <i class="fa fa-money-bill"></i> View Loan</a>
                                               </td>
                                           </tr>
                                       @empty
                                      @endforelse
                                    </tbody>
                                </table>

                        </div>

                    </div>
                </div>

                <!--/Tabs -->

            </div>
            <!--/ meta -->
        </div>

        <div class="col-sm-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title mt-0 mb-3">Account Summary</h4>
                    <div class="d-flex align-items-top">
                        <div class="profile-image">
                            <form method="post" enctype="multipart/form-data">
                                <input type="file" id="profile_image" class="d-none">
                            </form>
                            <i class="edit-image fa fa-edit text-success" onclick="uploadImage()"></i>
                            <img id="loader" class="loading-image" src="{{asset('assets/images/spinner.gif')}}" height="48">
                            <img id="profile_image" src="{{$borrower->image != null ?asset('/storage/borrowers/'.$borrower->image): asset('/assets/images/users/dp.jpg')}}" class="flex-shrink-0 rounded-circle avatar-xl img-thumbnail float-start me-3">
                        </div>


                        <div class="flex-grow-1 overflow-hidden">
                            <h4 class="m-0">{{$borrower->name}}</h4>
                            <p class="text-muted"><i>{{$borrower->id}}</i></p>
                            <span class="badge bg-success rounded-pill float-start">Borrower Type <i class="mdi mdi-trending-up"> {{$borrower->type->value}}</i> </span>
                        </div>

                        <div class="clearfix"></div>
                    </div>

                    <ul class="list-group mb-0 user-list">
                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user-desc">
                                    <h5 class="name mt-0 mb-1">Outstanding Loan</h5>
                                    <p class="desc text-muted mb-0 font-15">
                                        {{
                                           number_format($loans->sum(function($loan){
                                               return ($loan->transactions->sum('debit') - $loan->transactions->sum('credit'))  + $loan->interest_balance($loan->application->method);
                                           }), 2)
                                        }}
                                    </p>
                                </div>
                            </a>
                        </li>


                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user-desc">
                                    <h5 class="name mt-0 mb-1">Savings</h5>
                                    <p class="desc text-muted mb-0 font-15">
                                        {{
                                          number_format($accounts->sum(function($account){
                                              if($account->products->type == 'saving'){
                                                  return $account->transactions->sum('credit') - $account->transactions->sum('debit');
                                              }
                                          }), 2)
                                       }}
                                    </p>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user-desc">
                                    <h5 class="name mt-0 mb-1">Deposit</h5>
                                    <p class="desc text-muted mb-0 font-15">
                                        {{
                                           number_format($accounts->sum(function($account){
                                               if($account->products->type == 'deposit'){
                                                   return $account->transactions->sum('credit') - $account->transactions->sum('debit');
                                               }
                                           }), 2)
                                        }}
                                    </p>
                                </div>
                            </a>
                        </li>



                    </ul>
                </div>
            </div>
            <div class="card">
                <div class="card-body">


                    <h4 class="header-title mt-0 mb-3"><i class="mdi mdi-notification-clear-all me-1"></i> Other Information</h4>

                    <ul class="list-group mb-0 user-list">
                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user float-start me-3">
                                    <i class="mdi mdi-circle text-primary"></i>
                                </div>
                                <div class="user-desc overflow-hidden">
                                    <h5 class="name mt-0 mb-1">Address</h5>
                                    <span class="desc text-muted font-13 text-truncate d-block">
                                        <ul>
                                            <li><strong>Place:</strong> {{$borrower->address}}</li>
                                            <li><strong>Street:</strong> {{$borrower->street}}</li>
                                            <li><strong>House Number:</strong> {{$borrower->house_number}}</li>
                                            <li><strong>Business:</strong> {{$borrower->business_address}}</li>
                                        </ul>

                                    </span>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user float-start me-3">
                                    <i class="mdi mdi-circle text-primary"></i>
                                </div>
                                <div class="user-desc overflow-hidden">
                                    <h5 class="name mt-0 mb-1">Sheha Info</h5>
                                    <span class="desc text-muted font-13 text-truncate d-block">
                                        <ul>
                                            <li><strong>Sheha Name:</strong> {{$borrower->sheha_name}}</li>
                                            <li><strong>Sheha Phone:</strong> {{$borrower->sheha_phone}}</li>
                                            <li><strong>Sheha Email:</strong> {{$borrower->sheha_email}}</li>
                                        </ul>

                                    </span>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user float-start me-3">
                                    <i class="mdi mdi-circle text-success"></i>
                                </div>
                                <div class="user-desc overflow-hidden">
                                    <h5 class="name mt-0 mb-1">Phone Numbers</h5>
                                    <span class="desc text-muted font-13 text-truncate d-block">
                                        <ul>
                                            <li>{{$borrower->phone1}}</li>
                                            <li>{{$borrower->phone2}}</li>
                                        </ul>
                                    </span>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user float-start me-3">
                                    <i class="mdi mdi-circle text-pink"></i>
                                </div>
                                <div class="user-desc overflow-hidden">
                                    <h5 class="name mt-0 mb-1">Occupation </h5>
                                    <span class="desc text-muted font-13 text-truncate d-block">{{$borrower->occupation}}</span>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user float-start me-3">
                                    <i class="mdi mdi-circle text-muted"></i>
                                </div>
                                <div class="user-desc overflow-hidden">
                                    <h5 class="name mt-0 mb-1">Email</h5>
                                    <span class="desc text-muted font-13 text-truncate d-block">{{$borrower->email}}</span>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user float-start me-3">
                                    <i class="mdi mdi-circle text-danger"></i>
                                </div>
                                <div class="user-desc overflow-hidden">
                                    <h5 class="name mt-0 mb-1">Next of Kin</h5>
                                    <span class="desc text-muted font-13 text-truncate d-block">
                                        <ul>
                                            <li><strong>Name 1: </strong>{{$borrower->kin_name}}</li>
                                            <li><strong>Address 1: </strong>{{$borrower->kin_address}}</li>
                                            <li><strong>Phone 1: </strong> {{$borrower->kin_phone}}</li>
                                            <li><strong>Relation 1: </strong> {{$borrower->kin_relation}}</li>
                                        </ul>
                                        <hr/>
                                        <ul>
                                            <li><strong>Name 2: </strong>{{$borrower->kin2_name}}</li>
                                            <li><strong>Address 2: </strong>{{$borrower->kin2_address}}</li>
                                            <li><strong>Phone 2: </strong> {{$borrower->kin2_phone}}</li>
                                            <li><strong>Relation 2: </strong> {{$borrower->kin2_relation}}</li>
                                        </ul>
                                    </span>
                                </div>
                            </a>
                        </li>

                        <li class="list-group-item">
                            <a href="#" class="user-list-item">
                                <div class="user float-start me-3">
                                    <i class="mdi mdi-circle text-danger"></i>
                                </div>
                                <div class="user-desc overflow-hidden">
                                    <h5 class="name mt-0 mb-1">Dates Record</h5>
                                    <span class="desc text-muted font-13 text-truncate d-block">
                                        <ul>
                                            <li><strong>Birth: </strong>{{$borrower->dob}}</li>
                                            <li><strong>Registered: </strong>{{$borrower->created_at}}</li>
                                            <li><strong>Edited: </strong> {{$borrower->updated_at}}</li>
                                        </ul>
                                    </span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

 <!--Models-->
    @include('includes.models')
 <!--end models-->
@endsection

@section('scripts')
    <script>
        //Capture information of select account for post
        $('.addTransaction').on('click', function () {
            $('#account_id').val($(this).attr('data-account'))
            $('#relation_id').val($(this).attr('data-relation'))
        })


        $('.transactions').on('click', function(){
            let relation_id =  $(this).attr('data-relation')
            $.ajax({
                method: 'get',
                url: '/product/transactions/' + relation_id,
                success: function (data) {
                    $('#transactions').html(data)
                }
            })

        })

        //profile image upload
        function uploadImage() {
            let input = document.createElement('input');
            input.type = 'file';
            input.onchange = _ => {
                let files =   Array.from(input.files);

                $('#loader').css('display', 'block')
                let form_data = new FormData();
                form_data.append('file', files[0]);
                form_data.append('borrower', {{$borrower->id}});

                $.ajax({
                    method: 'post',
                    url: '{{route('borrower.image')}}',
                    data: form_data,
                    processData: false,
                    contentType: false,
                    success: function(data){
                        $('#profile_image').prop({'src':data})
                        $('#loader').css('display', 'none')
                    }
                })
            };
            input.click();

        }

    </script>
@endsection
