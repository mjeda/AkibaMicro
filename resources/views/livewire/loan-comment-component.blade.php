<div>
    <div class="px-3">
        <div class="row">

            <div class="col mb-3">
                <label for="comment" class="form-label">Comment</label>
                <textarea class="form-control" name="comment" wire:model="comment"></textarea>
                @error('comment')
                <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                    <li class="parsley-required">{{ $message }}</li>
                </ul>
                @enderror
            </div>


        </div>


        <div class="mb-2 mt-2 text-center">
            <button class="btn  btn-primary" wire:click="store">
                <span wire:loading class="lds-dual-ring"></span>
                Post Comment</button>
        </div>

        <div class="row">
            <div class="col" style="height: 300px;overflow-y: scroll">
                @forelse($comments as $comment)
                    <div class="container bg-gray mb-2" role="alert" >
                        <div class="toast-header">
                            <strong class="me-auto">{{$comment->user->name}}</strong>
                            <small>{{$comment->created_at->diffForHumans()}}</small>
                            @if($comment->loan->status == 'CREATED' && $comment->user->id == auth()->id())
                            <button type="button" class="btn-close ms-2"
                                    onclick="return confirm('Are you sure?') ? @this.destroy({{$comment->id}}) : false"></button>
                            @endif
                        </div>
                        <div class="toast-body">
                            {{$comment->comment}}
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>


    </div>
</div>
