<div>
    <h4 class="header-title">Loan Documents</h4>
    <p class="text-muted font-13">Attach all loan's documents here</p>
{{--    <div wire:loading>--}}
{{--        Processing Request...--}}
{{--    </div>--}}
    <div  class="px-3">

            <div class="bg-gray p-2 mb-2 rounded-2">
            <div class="row">
                <div class="col mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" wire:model = "title" name="title" class="form-control @error('title') parsley-error @enderror">
                    @error('title')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="file" class="form-label">File</label>
                    <input type="file" wire:model = "file" name="file" class="form-control @error('file') parsley-error @enderror">
                    @error('file')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="mb-2">
                    <button class="btn  btn-primary float-end" wire:click="upload">
                        <span wire:loading class="lds-dual-ring"></span>
                        <i class="fa fa-plus-circle"></i> Add Document</button>
                </div>
            </div>
        </div>



        <table class="table table-bordered table-hover table-sm">
            <thead>
            <tr class="bg-gray">
                <th>Title</th>
                <th>Size</th>
                <th>Format</th>
                <th>Action</th>
            </tr>
            </thead>

            <tbody>
            @forelse($files as $file)
                <tr>
                    <td>{{$file->title}}</td>
                    <td>{{formatBytes($file->size)}}</td>
                    <td>{{$file->extension}}</td>
                    <td>Delete</td>

                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center text-danger">No content</td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>


</div>

