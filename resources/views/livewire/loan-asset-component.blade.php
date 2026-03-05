<div>
    <h4 class="header-title">Loan Assets /Collaterals</h4>
    <p class="text-muted font-13">List all borrower asset that apply as collaterals</p>
{{--    <div wire:loading>--}}
{{--        Processing Request...--}}
{{--    </div>--}}
    <div  class="px-3">

            <div class="bg-gray p-2 mb-2 rounded-2">
                <div class="row">
                    <div class="col mb-3">
                        <label for="ownership" class="form-label">Ownership</label>
                        <select name="ownership" wire:model = "ownership" id="ownership" class="form-control @error('name') parsley-error @enderror">
                            <option>Self Owned</option>
                            <option>Third-party</option>
                        </select>
                        @error('ownership')
                        <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                            <li class="parsley-required">{{ $message }}</li>
                        </ul>
                        @enderror
                    </div>

                    <div class="col mb-3">
                        <label for="particular" class="form-label">Title</label>
                        <input type="text" wire:model = "particular" name="contact" class="form-control @error('particular') parsley-error @enderror">
                        @error('particular')
                        <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                            <li class="parsley-required">{{ $message }}</li>
                        </ul>
                        @enderror
                    </div>

                    <div class="col mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" wire:model = "quantity" name="quantity" class="form-control @error('quantity') parsley-error @enderror">
                        @error('quantity')
                        <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                            <li class="parsley-required">{{ $message }}</li>
                        </ul>
                        @enderror
                    </div>

                    <div class="col mb-3">
                        <label for="value" class="form-label">Value/Price</label>
                        <input type="text" wire:model = "value" name="value" class="money-input form-control @error('value') parsley-error @enderror">
                        @error('value')
                        <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                            <li class="parsley-required">{{ $message }}</li>
                        </ul>
                        @enderror
                    </div>

                    <div class="col mb-3">
                        <label for="location" class="form-label"> Location</label>
                        <input type="text" wire:model = "location" name="location" class="form-control @error('location') parsley-error @enderror">
                        @error('location')
                        <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                            <li class="parsley-required">{{ $message }}</li>
                        </ul>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <button class="btn  btn-primary float-end" wire:click="store">
                            <span wire:loading class="lds-dual-ring"></span>
                            <i class="fa fa-plus-circle"></i> Add Asset</button>
                    </div>
                </div>

            </div>


        <table class="table table-bordered table-hover table-sm">
            <thead>
            <tr class="bg-gray">
                <th>Ownership</th>
                <th>Title</th>
                <th>Quantity</th>
                <th>Value</th>
                <th>Location</th>
            </tr>
            </thead>

            <tbody>
            @forelse($assets as $asset)
                <tr>
                    <td>{{$asset->ownership}}</td>
                    <td>{{$asset->particular}}</td>
                    <td>{{$asset->quantity}}</td>
                    <td>{{$asset->value}}</td>
                    <td>{{$asset->location}}</td>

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

