@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Journal Entries</h4>
                    <p class="text-muted font-14 mb-3">
                        Manage and search all transactions
                    </p>

                    @can('create entry')
                    <div class="float-end mb-2">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#postEntry" class="btn btn-primary btn-sm ">Create Entry</a>
                    </div>
                    @endcan
                </div>

            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table mb-0 table-sm table-hover">
                            <thead class="table-dark">
                            <tr>
                                <th>Document No.</th>
                                <th>Value Date</th>
                                <th>Post Date</th>
                                <th>Account</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Description</th>
                                <th>User</th>
                                <th>branch</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>

                            @forelse($entries as $entry)
                                <tr>
                                    <td>{{$entry->document_no}}</td>
                                    <td>{{$entry->value_date}}</td>
                                    <td>{{$entry->created_at}}</td>
                                    <td>{{$entry->ledger->name}}</td>
                                    <td>{{number_format($entry->debit, 2)}}</td>
                                    <td>{{number_format($entry->credit, 2)}}</td>
                                    <td>{{$entry->description}}</td>
                                    <td>{{$entry->user->name}}</td>
                                    <td>{{$entry->branch->name}}</td>
                                    <td>
                                        @can('Delete entry')
                                        <a href="{{ route('journal.delete', $entry) }}" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to reverse (delete) this?')">Reverse</a>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No Records</td>
                                </tr>
                            @endforelse

                            </tbody>
                        </table>

                        {{$entries->links()}}

                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->


    </div>

    <!-- Journal Post Modal -->
    <div id="postEntry" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Journal Entry Posting</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{route('journal.store_general')}}" method="post" class="px-3" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col mb-3">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" name="date" class="form-control @error('date') parsley-error @enderror">
                                @error('date')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>

                            <div class="col mb-3">
                                <label for="method" class="form-label">Debit</label>
                                <select name="debit" class="form-control @error('debit') parsley-error @enderror">
                                    @forelse($ledgers as $ledger)
                                        <option value="{{$ledger->id}}">{{$ledger->name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                                @error('debit')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>

                            <div class="col mb-3">
                                <label for="method" class="form-label">Credit</label>
                                <select name="credit" class="form-control @error('credit') parsley-error @enderror">
                                    @forelse($ledgers as $ledger)
                                        <option value="{{$ledger->id}}">{{$ledger->name}}</option>
                                    @empty
                                    @endforelse
                                </select>
                                @error('credit')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>

                            <div class="col mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="text" step="0.01" name="amount" class="form-control @error('amount') parsley-error @enderror money_input">
                                @error('amount')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>


                        </div>

                        <div class="row">
                            <div class="col mb-3">
                                <label for="product" class="form-label">Memo  <a href="#" id="upload"><i class="fa fa-file-upload"></i></a> <i id="selected"></i> </label>
                                <input type="file" id="uploadInput" name="attachment" style="display: none">
                                <textarea name="memo" class="form-control @error('memo') parsley-error @enderror"></textarea>
                                @error('memo')
                                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                    <li class="parsley-required">{{ $message }}</li>
                                </ul>
                                @enderror
                            </div>
                        </div>


                        <div class="mb-2 text-center">
                            <button class="btn  btn-primary" type="submit">Post Entry</button>
                        </div>

                    </form>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
@endsection

@section('scripts')
    <script>
        $('#upload').on('click', function (){
            $("#uploadInput").focus().trigger("click");

            $('#uploadInput').change(function(e){
                let fileName = e.target.files[0].name;
                $('#selected').text( fileName)
            });
        })
    </script>
@endsection
