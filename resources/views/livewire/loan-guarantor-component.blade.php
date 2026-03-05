<div>
    <h4 class="header-title">Loan Guarantors</h4>
    <p class="text-muted font-13">Fill in loan guarantors information</p>
{{--    <div wire:loading>--}}
{{--        Processing Request...--}}
{{--    </div>--}}
    <div  class="px-3">

         <div class="bg-gray p-2 mb-2 rounded-2">
            <div class="row">
                <div class="col mb-3">
                    <label for="name" class="form-label">Full name</label>
                    <input type="text" wire:model = "name" name="name" class="form-control @error('name') parsley-error @enderror">
                    @error('name')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="contact" class="form-label">Contact</label>
                    <input type="text" wire:model = "contact" name="contact" class="form-control @error('contact') parsley-error @enderror">
                    @error('contact')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="number" wire:model = "age" name="age" class="form-control @error('age') parsley-error @enderror">
                    @error('age')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="relative_name" class="form-label">Name of father/husband</label>
                    <input type="text" wire:model = "relative_name" name="relative_name" class="form-control @error('relative_name') parsley-error @enderror">
                    @error('relative_name')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="address" class="form-label"> Address</label>
                    <input type="text" wire:model = "address" name="address" class="form-control @error('address') parsley-error @enderror">
                    @error('address')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>


            </div>
            <div class="row">
                <div class="col mb-3">
                    <label for="permanent_address" class="form-label">Permanent Address</label>
                    <input type="text" wire:model = "permanent_address" name="permanent_address" class="form-control @error('permanent_address') parsley-error @enderror">
                    @error('permanent_address')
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
                    <label for="relation" class="form-label">Relation with Borrower</label>
                    <input type="text" wire:model = "relation" name="relation" class="form-control @error('relation') parsley-error @enderror">
                    @error('relation')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="monthly_income" class="form-label">Monthly Income</label>
                    <input type="text" wire:model = "monthly_income" name="monthly_income" class="money_input form-control @error('monthly_income') parsley-error @enderror">
                    @error('monthly_income')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>

                <div class="col mb-3">
                    <label for="monthly_expenditure" class="form-label">Monthly Expenditure</label>
                    <input type="text" wire:model = "monthly_expenditure" name="monthly_expenditure" class="money_input form-control @error('monthly_expenditure') parsley-error @enderror">
                    @error('monthly_expenditure')
                    <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                        <li class="parsley-required">{{ $message }}</li>
                    </ul>
                    @enderror
                </div>
                <div class="mb-2 ">
                    <button class="btn  btn-primary float-end" wire:click="store">
                        <span wire:loading class="lds-dual-ring"></span>
                        <i class="fa fa-plus-circle"></i> Add Guarantor</button>
                </div>

            </div>
        </div>



        <table class="table table-bordered table-hover table-sm">
            <thead>
            <tr class="bg-gray">
                <th>Name</th>
                <th>Contact</th>
                <th>Age</th>
                <th>Address</th>
                <th>P. Address</th>
                <th>Qual.</th>
                <th>Relation</th>
                <th>Income</th>
                <th>Expenditure</th>
                <th>Father/husband</th>
            </tr>
            </thead>

            <tbody>
            @forelse($guarantors as $guarantor)
                <tr>
                    <td>{{$guarantor->name}}</td>
                    <td>{{$guarantor->contact}}</td>
                    <td>{{$guarantor->age}}</td>
                    <td>{{$guarantor->address}}</td>
                    <td>{{$guarantor->permanent_address}}</td>
                    <td>{{$guarantor->qualification}}</td>
                    <td>{{$guarantor->relation}}</td>
                    <td>{{$guarantor->monthly_income}}</td>
                    <td>{{$guarantor->monthly_expenditure}}</td>
                    <td>{{$guarantor->relative_name}}</td>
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

