@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box page-title-box-alt">
                    <h4 class="page-title">Message Management</h4>
                    <p class="text-muted font-14 mb-3">
                        Relatives and other associated message records
                    </p>
                </div>
            </div>
        </div>
        <!-- end page title -->

        <!-- Form row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <table class="table mb-0">
                            <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Sender</th>
                                <th>Branch</th>
                                <th>Channel</th>
                                <th>Subject</th>
                                <th>Body</th>
                                <th>Created_at</th>
                                <th>Updated_at</th>
                            </tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $message)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $message->user->username }}</td>
                                        <td>{{ $message->branch->name }}</td>
                                        <td>{{ $message->channel }}</td>
                                        <td>{{ $message->subject }}</td>
                                        <td>{{ $message->body }}</td>
                                        <td>{{ $message->created_at }}</td>
                                        <td>{{ $message->updated_at }}</td>
                                    </tr>
                                @empty
                                    <tr colspan="5">
                                        <td colspan="8" class="text-danger text-center">No content added</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $messages->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->


    </div>
@endsection
