<!-- Add Account to Borrower Modal -->
<div id="addProduct" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Add New Product</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{route('borrower.attach.product', $borrower)}}" class="px-3" method="post">
                 @csrf
                    <div class="mb-3">
                        <label for="product" class="form-label">Select a product</label>
                        <select name="product_id" class="form-control">
                            @forelse($products as $product)
                                <option value="{{$product->id}}">{{$product->name}}</option>
                            @empty
                                <option>No Product</option>
                            @endforelse
                        </select>

                    </div>


                    <div class="mb-2 text-center">
                        <button class="btn  btn-primary" type="submit">Add Product</button>
                    </div>

                </form>

            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<!-- Add Transaction Modal -->
<div id="addTransaction" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Post New Transaction</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="{{route('journal.store', $borrower->id)}}" method="post" class="px-3">
                  @csrf

                    <input type="hidden" id="account_id" name="account_id" value="">
                    <input type="hidden" id="relation_id" name="relation_id" value="">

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
                           <label for="method" class="form-label">Method</label>
                           <select name="payment_method" class="form-control @error('payment_method') parsley-error @enderror">
                               @forelse($ledgers as $ledger)
                                   <option value="{{$ledger->id}}">{{$ledger->name}}</option>
                               @empty
                               @endforelse
                           </select>
                           @error('payment_method')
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

                       <div class="col mb-3">
                           <label for="transaction" class="form-label">Transaction</label>
                           <select name="transaction" class="form-control @error('transaction') parsley-error @enderror">
                               <option>Deposit</option>
                               <option>Withdrawal</option>
                           </select>
                           @error('transaction')
                           <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                               <li class="parsley-required">{{ $message }}</li>
                           </ul>
                           @enderror
                       </div>


                   </div>

                    <div class="row">
                        <div class="col mb-3">
                            <label for="product" class="form-label">Memo</label>
                            <textarea name="memo" class="form-control @error('memo') parsley-error @enderror"></textarea>
                            @error('memo')
                            <ul class="parsley-errors-list filled" id="parsley-id-53" aria-hidden="false">
                                <li class="parsley-required">{{ $message }}</li>
                            </ul>
                            @enderror
                        </div>
                    </div>



                    <div class="mb-2 text-center">
                        <button class="btn  btn-primary" type="submit">Post Transaction</button>
                    </div>

                </form>

            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<!-- Deposit History Modal -->
<div id="transactionHistory" class="modal" tabindex="-1"  aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myLargeModalLabel">Transactions</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="transactions"></div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>
