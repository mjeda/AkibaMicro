<div class="mb-2">
    <h4 class="header-title">Basic Information</h4>
    <p class="text-muted font-13">Fill in basic loan information</p>
    <div  class="px-3">
        <div class="bg-gray">
            <div class="row">
                <div class="col mb-3">
                    <label for="address" class="form-label">Present Address</label>
                    <input type="text" wire:model = "current_address" name="current_address" class="form-control @error('current_address') parsley-error @enderror">
                    @error('current_address')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="qualification" class="form-label">Qualification</label>
                    <input type="text" wire:model = "qualification" name="qualification" class="form-control @error('qualification') parsley-error @enderror">
                    @error('qualification')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="family_member" class="form-label">Family Member</label>
                    <input type="number" wire:model = "family_members" name="family_member" class="form-control @error('family_member') parsley-error @enderror">
                    @error('family_member')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="family_income" class="form-label">Monthly Family Income</label>
                    <input type="text" wire:model = "family_income" name="family_income" class="money_input form-control @error('family_income') parsley-error @enderror">
                    @error('family_income')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>


            </div>
            <div class="row">
                <div class="col mb-3">
                    <label for="family_expenditure" class="form-label">Monthly Family Expenditure</label>
                    <input type="text" wire:model = "family_expenditure" name="family_expenditure" class="money_input form-control @error('family_expenditure') parsley-error @enderror">
                    @error('family_expenditure')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="loan_amount" class="form-label">Loan Amount</label>
                    <input type="text" wire:model = "loan_amount" name="loan_amount" class="money_input form-control @error('loan_amount') parsley-error @enderror">
                    @error('loan_amount')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="loan_term" class="form-label">Loan Term</label>
                    <input type="number" step="0.01" wire:model = "loan_term" name="loan_term" class="form-control @error('loan_term') parsley-error @enderror">
                    @error('loan_term')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="loan_rate" class="form-label">Loan Rate</label>
                    <input type="number" step="0.01" wire:model = "loan_rate" name="loan_rate" class="form-control @error('loan_rate') parsley-error @enderror">
                    @error('loan_rate')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                    <div class="mb-2">
                        <button class="btn  btn-primary float-end" wire:click="store">
                            <span wire:loading class="lds-dual-ring"></span>
                            <i class="fa fa-plus-circle"></i> Save Information</button>
                    </div>

            </div>

        </div>

    </div>
</div>
