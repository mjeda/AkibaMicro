<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\ExpensesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LoanCalculatorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanGuarantorController;
use App\Http\Controllers\LoanPurposeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OptionController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\LoanDocumentController;
use App\Jobs\SmsJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware("auth")->group(function (){

//Dashboard
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard/collection', [HomeController::class, 'collection_data'])->name('dashboard.collection.data');
Route::get('/dashboard/revenue', [HomeController::class, 'revenue_data'])->name('dashboard.revenue.data');

//Borrowers
Route::get('borrowers', [BorrowerController::class, 'index'])->name('borrower.index')->middleware(['can:manage borrowers']);
Route::get('/borrower/search', [BorrowerController::class,'search'])->name('borrowers.search')->middleware(['can:manage borrowers']);
Route::post('borrower/image', [BorrowerController::class,'image_upload'])->name('borrower.image')->middleware(['can:edit borrower']);
Route::get('borrower/create', [BorrowerController::class, 'create'])->name('borrower.create')->middleware('can:create borrower');
Route::post('borrower/store', [BorrowerController::class, 'store'])->name('borrower.store')->middleware('can:create borrower');
Route::get('borrower/show/{borrower}', [BorrowerController::class, 'show'])->name('borrower.show')->middleware('can:show borrower');
Route::get('borrower/edit/{borrower}', [BorrowerController::class, 'edit'])->name('borrower.edit')->middleware('can:edit borrower');
Route::post('borrower/update/{borrower}', [BorrowerController::class, 'update'])->name('borrower.update')->middleware('can:edit borrower');
Route::get('borrower/delete/{borrower}', [BorrowerController::class, 'destroy'])->name('borrower.delete')->middleware('can:delete borrower');
Route::post('borrower/attach/{borrower}', [BorrowerController::class, 'attach_product'])->name('borrower.attach.product')->middleware('can:edit borrower');


// Branch
Route::get('branches', [BranchController::class, 'index'])->name('branch.index')->middleware('can:manage branches');
Route::get('branch/create', [BranchController::class, 'create'])->name('branch.create')->middleware('can:create branch');
Route::post('branch/store', [BranchController::class, 'store'])->name('branch.store')->middleware('can:create branch');
Route::get('branch/edit/{branch}', [BranchController::class, 'edit'])->name('branch.edit')->middleware('can:edit branch');
Route::post('branch/update/{branch}', [BranchController::class, 'update'])->name('branch.update')->middleware('can:edit branch');
Route::get('branch/delete/{branch}', [BranchController::class, 'destroy'])->name('branch.delete')->middleware('can:delete branch');

// Account
Route::get('accounts', [AccountController::class, 'index'])->name('account.index')->middleware('can:manage accounts');
Route::get('account/create', [AccountController::class, 'create'])->name('account.create')->middleware('can:create account');
Route::post('account/store', [AccountController::class, 'store'])->name('account.store')->middleware('can:create account');
Route::get('account/edit/{account}', [AccountController::class, 'edit'])->name('account.edit')->middleware('can:edit account');
Route::post('account/update/{account}', [AccountController::class, 'update'])->name('account.update')->middleware('can:edit account');
Route::get('account/delete/{account}', [AccountController::class, 'destroy'])->name('account.delete')->middleware('can:delete account');

// Products
Route::get('products/{type}', [ProductController::class, 'index'])->name('product.index')->middleware('can:manage products');
Route::get('product/{type}/create', [ProductController::class, 'create'])->name('product.create')->middleware('can:create product');
Route::post('product/{type}/store', [ProductController::class, 'store'])->name('product.store')->middleware('can:create product');
Route::get('product/edit/{product}', [ProductController::class, 'edit'])->name('product.edit')->middleware('can:edit product');
Route::post('product/update/{product}', [ProductController::class, 'update'])->name('product.update')->middleware('can:edit product');
Route::get('product/delete/{product}', [ProductController::class, 'destroy'])->name('product.delete')->middleware('can:delete product');
Route::get('product/transactions/{relation_id}', [ProductController::class, 'transaction_history'])->name('product.transaction_history')->middleware('can:show borrower');
Route::get('product/deposit_slip/{entry_id}', [ProductController::class, 'deposit_slip'])->name('product.deposit.slip')->middleware('can:show borrower');

// People
Route::get('people', [PersonController::class, 'index'])->name('person.index')->middleware('can:manage people');
Route::get('person/create', [PersonController::class, 'create'])->name('person.create')->middleware('can:create person');
Route::post('person/store', [PersonController::class, 'store'])->name('person.store')->middleware('can:create person');
Route::get('person/edit/{person}', [PersonController::class, 'edit'])->name('person.edit')->middleware('can:edit person');
Route::post('person/update/{person}', [PersonController::class, 'update'])->name('person.update')->middleware('can:edit person');
Route::get('person/delete/{person}', [PersonController::class, 'destroy'])->name('person.delete')->middleware('can:delete person');

// Option
Route::get('options', [OptionController::class, 'index'])->name('option.index')->middleware('can:manage options');
Route::get('option/create', [OptionController::class, 'create'])->name('option.create')->middleware('can:create option');
Route::post('option/store', [OptionController::class, 'store'])->name('option.store')->middleware('can:create option');
Route::get('option/edit/{option}', [OptionController::class, 'edit'])->name('option.edit')->middleware('can:edit option');
Route::post('option/update/{option}', [OptionController::class, 'update'])->name('option.update')->middleware('can:edit option');
Route::get('option/delete/{option}', [OptionController::class, 'destroy'])->name('option.delete')->middleware('can:delete option');

// Asset
Route::get('asset/index', [AssetController::class, 'index'])->name('asset.index')->middleware('can:manage assets');
Route::get('asset/create', [AssetController::class, 'create'])->name('asset.create')->middleware('can:create asset');
Route::post('asset/store', [AssetController::class, 'store'])->name('asset.store')->middleware('can:create asset');
Route::get('asset/edit/{asset}', [AssetController::class, 'edit'])->name('asset.edit')->middleware('can:edit asset');
Route::post('asset/update/{asset}', [AssetController::class, 'update'])->name('asset.update')->middleware('can:edit asset');
Route::get('asset/delete/{asset}', [AssetController::class, 'destroy'])->name('asset.delete')->middleware('can:delete asset');

// Message
Route::get('messages', [MessageController::class, 'index'])->name('message.index')->middleware('can:sending messages');
Route::get('message/create', [MessageController::class, 'create'])->name('message.create')->middleware('can:sending messages');
Route::post('message/store', [MessageController::class, 'store'])->name('message.store')->middleware('can:sending messages');

// User
Route::get('users', [UserController::class, 'index'])->name('user.index')->middleware('can:manage users');
Route::get('user/create', [UserController::class, 'create'])->name('user.create')->middleware('can:create user');
Route::post('user/store', [UserController::class, 'store'])->name('user.store')->middleware('can:create user');
Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit')->middleware('can:edit user');
Route::patch('user/{user}/update', [UserController::class, 'update'])->name('user.update')->middleware('can:edit user');
Route::get('user/{user}/delete', [UserController::class, 'deleteById'])->name('user.delete')->middleware('can:delete user');

//Journal entries
Route::get('journals/', [JournalController::class, 'index'])->name('journal.index')->middleware('can:view entries');
Route::post('journal/store/{borrower_id}', [JournalController::class, 'store'])->name('journal.store')->middleware('can:create entry');
Route::post('journal/store_general/', [JournalController::class, 'store_general'])->name('journal.store_general')->middleware('can:create entry');
Route::get('journal/delete/{entry}', [JournalController::class, 'destroy'])->name('journal.delete')->middleware('can:Delete entry');

//Transfer Entries
Route::get('transfers/', [TransferController::class, 'index'])->name('transfer.index')->middleware('can:bank transfer');
Route::post('transfer/store', [TransferController::class, 'store'])->name('transfer.store')->middleware('can:bank transfer');

//Loan route
Route::get('loans', [LoanController::class, 'index'])->name('loan.index')->middleware('can:manage loan applications');
Route::get('loan/show/{loan_id}', [LoanController::class, 'show'])->name('loan.show')->middleware('can:show loan');
Route::get('loan/create/{borrower_id}/{loan_id?}', [LoanController::class, 'create'])->name('loan.create')->middleware('can:process loan');
Route::get('loan/process/{process}/{loan_id}', [LoanController::class, 'process'])->name('loan.process')->middleware('can:process loan');
Route::get('loan/schedule', [LoanController::class, 'schedule'])->name('loan.schedule');
Route::post('loan/grant/{borrower}/{loan_id}', [LoanController::class, 'grant'])->name('loan.grant')->middleware('can:grant loan');
Route::post('loan/repayment/{borrower_id}', [LoanController::class, 'repayment'])->name('loan.repayment')->middleware('can:show loan');
Route::get('loan/repayment_receipt/{entry_id}', [LoanController::class, 'receipt'])->name('loan.repayment.receipt');
Route::get('loan/repayment_history/{schedule_id}', [LoanController::class, 'repaymentHistory'])->name('loan.repayment.history');
Route::get('loan/calculator', [LoanCalculatorController::class, 'index'])->name('loan.calculator')->middleware('can:loan calculator');
Route::get('loan/calculator/show', [LoanCalculatorController::class, 'show'])->name('loan.calculator.show')->middleware('can:loan calculator');


//Loan document
Route::get('loan/document/{document}', [LoanDocumentController::class, 'download'])->name('loan.document');

//loan guarantor
Route::get('loan/guarantor/{guarantor}', [LoanGuarantorController::class, 'show'])->name('loan.guarantor');

//loan purpose
Route::get('loan/purpose/{purpose}', [LoanPurposeController::class, 'show'])->name('loan.purpose');

//Income routes
Route::get('income/', [IncomeController::class, 'index'])->name('income.index')->middleware('can:manage incomes');
Route::get('income/create', [IncomeController::class, 'create'])->name('income.create')->middleware('can:create income');
Route::post('income/store', [IncomeController::class, 'store'])->name('income.store')->middleware('can:create income');
Route::get('income/print/{entry}', [IncomeController::class, 'show'])->name('income.print')->middleware('can:create income');

//expenses and voucher routes
Route::get('expenses/',  [ExpensesController::class, 'index'])->name('expenses.index')->middleware('can:manage expenses');
Route::get('vouchers/',  [VoucherController::class, 'index'])->name('voucher.index')->middleware('can:create income');
Route::get('voucher/create', [VoucherController::class, 'create'])->name('voucher.create')->middleware('can:create expense');
Route::post('voucher/store', [VoucherController::class, 'store'])->name('voucher.store')->middleware('can:create expense');
Route::get('voucher/process/{voucher}', [VoucherController::class, 'process'])->name('voucher.process')->middleware('can:process expense');

//report route
Route::get('reports/borrowers_ledger', [ReportController::class,'borrowers_ledger'])->name('reports.borrowers.ledger')->middleware('can:borrowers ledger');
Route::get('reports/outstanding_loans', [ReportController::class,'loan_outstanding'])->name('reports.loan.outstanding')->middleware('can:outstanding loans');
Route::get('reports/overdue_repayment', [ReportController::class,'overdue_repayment'])->name('reports.overdue.repayment')->middleware('can:overdue repayments');
Route::get('reports/account_summary', [ReportController::class,'account_summary'])->name('reports.account.summary')->middleware('can:account summary');
Route::get('reports/collection', [ReportController::class,'collection'])->name('reports.user.collection')->middleware('can:collection');
Route::get('reports/collection_details', [ReportController::class,'collection_details'])->name('reports.user.collection.details')->middleware('can:collection details');
Route::get('reports/trial_balance', [ReportController::class,'trial_balance'])->name('reports.trial_balance')->middleware('can:trial Balance');
Route::get('reports/balance_sheet', [ReportController::class,'balance_sheet'])->name('reports.balance_sheet')->middleware('can:balance Sheet');
Route::get('reports/pl_statement', [ReportController::class,'pl_statement'])->name('reports.pl_statement')->middleware('can:P/L statement');
Route::get('reports/account_statement/{account_id}/{relation_id}', [ReportController::class,'account_statement'])->name('reports.account_statement');

// User Permission
Route::get('user/permission/{user}', [UserController::class, 'showPermission'])->name('show.permission')->middleware('can:user permissions');
Route::post('user/permission/{user}', [UserController::class, 'storePermission'])->name('store.permission')->middleware('can:user permissions');

//User Profile
Route::get('user/profile', [UserController::class, 'profile'])->name('user.profile');
Route::patch('user/change-profile', [UserController::class, 'changeProfile'])->name('change.profile');
Route::patch('user/reset-password', [UserController::class, 'changePassword'])->name('change.password');

Route::get('user/change-password', [UserController::class, 'changePassword'])->name('change.password');
Route::patch('user/reset-password', [UserController::class, 'resetPassword'])->name('reset.password');
});

//scheduler kicker
Route::get('/scheduler', function () {
    Artisan::call('queue:work');
    return 'OK';
});

Route::get('/reminder', function () {
    Artisan::call('loan:reminder');
    return 'OK';
});

