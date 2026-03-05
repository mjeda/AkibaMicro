<div>
    <h4 class="header-title">Business Information</h4>
    <p class="text-muted font-13">Fill in loan purpose and business information</p>
{{--    <div wire:loading>--}}
{{--        Processing Request...--}}
{{--    </div>--}}
    <div  class="px-3">
        <div class="bg-gray p-2 mb-2 rounded-2">
            <div class="row">
                <div class="col mb-3">
                    <label for="title" class="form-label">Business Name</label>
                    <input type="text" wire:model = "title" name="title" class="form-control @error('title') parsley-error @enderror">
                    @error('title')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="address" class="form-label">Location</label>
                    <input type="text" wire:model = "address" name="address" class="form-control @error('address') parsley-error @enderror">
                    @error('address')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="experience" class="form-label">Experience</label>
                    <input type="number" wire:model = "experience" name="experience" class="form-control @error('experience') parsley-error @enderror">
                    @error('experience')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="license_no" class="form-label">License Number</label>
                    <input type="text" wire:model = "license_no" name="relative_name" class="form-control @error('license_no') parsley-error @enderror">
                    @error('license_no')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="license_expire" class="form-label"> License Expire</label>
                    <input type="date" wire:model = "license_expire" name="license_expire" class="form-control @error('license_expire') parsley-error @enderror">
                    @error('license_expire')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>


            </div>
            <div class="row">
                <div class="col mb-3">
                    <label for="bank_name" class="form-label">Bank Name</label>
                    <input type="text" wire:model = "bank_name" name="bank_name" class="form-control @error('bank_name') parsley-error @enderror">
                    @error('bank_name')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="bank_account" class="form-label">Bank Account</label>
                    <input type="text" wire:model = "bank_account" name="bank_account" class="form-control @error('bank_account') parsley-error @enderror">
                    @error('bank_account')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="bank_branch" class="form-label">Bank Branch</label>
                    <input type="text" wire:model = "bank_branch" name="bank_branch" class="form-control @error('bank_branch') parsley-error @enderror">
                    @error('bank_branch')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="monthly_income" class="form-label">Options</label>

                   <div class="form-check">
                       <input type="checkbox" wire:model = "rented" name="rented" checked="{{$rented==0?'false':'checked'}}" id="rented" class="form-check-input">
                       <label class="form-check-label" for="rented">
                           Rented ?
                       </label>
                   </div>

                    <div class="form-check">
                        <input type="checkbox" wire:model = "tax_payer" name="tax_payer" checked="{{$tax_payer==0?'false':'checked'}}" id="tax_payer" class="form-check-input ml-3">
                        <label class="form-check-label" for="tax_payer">
                            Tax Payer ?
                        </label>
                    </div>

                </div>

                <div class="col mb-3">
                    <label for="tin" class="form-label">TIN Number</label>
                    <input type="text" wire:model = "tin" name="tin" class="form-control @error('tin') parsley-error @enderror ">
                    @error('tin')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                    <div class="mb-2 ">
                        <button class="btn  btn-primary float-end" wire:click="store">
                            <span wire:loading class="lds-dual-ring"></span>
                            <i class="fa fa-plus-circle"></i> Save Information</button>
                    </div>

            </div>
        </div>


    </div>


</div>

