<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Borrower;
use App\Models\BorrowerProduct;
use App\Models\Branch;
use App\Models\JournalEntry;
use App\Models\Option;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class BorrowerController extends Controller
{
    public function index()
    {
        return view("borrowers.index")->with([
            "borrowers" => Borrower::with('branch','type')->orderBy('id','desc')->paginate(50)
        ]);
    }

    public function search(Request $request){
        return view("borrowers.index")->with([
            "borrowers" => Borrower::with('branch','type')
                ->where('name', 'LIKE', "%{$request->keyword}%")
                ->orWhere('account_no', 'LIKE', "%{$request->keyword}%")
                ->orWhere('phone1', 'LIKE', "%{$request->keyword}%")
                ->orWhere('phone2', 'LIKE', "%{$request->keyword}%")
                ->paginate(50)
        ]);
    }

    public function image_upload(Request  $request)
    {
        $request->validate([
            'file' => 'image|max:9024', // 9MB Max
        ]);

        $borrower = Borrower::find($request->borrower);
        $request->file->store('public/borrowers');
        $path =  $request->file->hashName();
        $borrower->image = $path;
        $borrower->save();
        return "'".asset('storage/borrowers/'.$path)."'";
    }

    public function create()
    {
        return view('borrowers.create')->with([
            "branches" => Branch::all(),
            "types" => Option::where("type", "borrower")->get(),
        ]);
    }

    public function store(Request $request)
    {
        $is_valid = $this->validate($request, [
            "name" => ["required"],
            "gender" => ["required"],
            "occupation" => ["required"],
            "phone1" => ["required"],
            "address" => ["required"],
            "street" => ["required"],
            "branch_id" => ["required"],
            "type_id" => ["required"]
        ]);

        Borrower::create(array_merge($is_valid, [
            'account_no' => rand(18546,99999),
            "email" => $request->input("email"),
            "phone2" => $request->input("phone2"),
            "dob" => $request->input("dob"),
            "business_address" => $request->input("business_address"),
            "house_number" => $request->input("house_number"),
            "source_income" => $request->input("source_income"),
            "sheha_name" => $request->input("sheha_name"),
            "sheha_phone" => $request->input("sheha_phone"),
            "sheha_email" => $request->input("sheha_email"),
            "kin_name" => $request->input("kin1_name"),
            "kin_address" => $request->input("kin1_address"),
            "kin_phone" => $request->input("kin1_phone"),
            "kin_relation" => $request->input("kin1_relation"),
            "kin2_name" => $request->input("kin2_name"),
            "kin2_address" => $request->input("kin2_address"),
            "kin2_phone" => $request->input("kin2_phone"),
            "kin2_relation" => $request->input("kin2_relation"),
            "user_id" => Auth::id()
        ]));

        return redirect()->route("borrower.index")->with("success", "Borrower created");
    }


    public function show(Borrower $borrower)
    {
        $entries =  JournalEntry::with('pair_all','ledger','user','branch')
            ->where('borrower_id', $borrower->id)
            ->orderBy('document_no','desc')
            ->paginate(50);


        $accounts = BorrowerProduct::whereHas('products', function ($item){
            $item->where('type','!=', 'Loan');
        })->where('borrowers_id', $borrower->id)->get();

        $loans = BorrowerProduct::whereHas('products', function ($item){
            $item->where('type', 'Loan');
        })->where('borrowers_id', $borrower->id)->get();

        $products = Product::where('type', '!=', 'Loan')->get();

        $ledgers =  Account::where('category','Current Asset')->get();

        return view('borrowers.show',
            [
                'borrower' => $borrower,
                'entries' => $entries,
                'accounts' => $accounts,
                'loans' => $loans,
                'products' => $products,
                'ledgers' => $ledgers
            ]);
    }


    public function edit(Borrower $borrower)
    {
        $borrower->load(['type', 'branch']);
        return view('borrowers.edit')->with([
            "branches" => Branch::all(),
            "borrower" => $borrower,
            "types" => Option::where("type", "borrower")->get(),
        ]);
    }


    public function update(Request $request, Borrower $borrower)
    {
        $is_valid = $this->validate($request, [
            "name" => ["required"],
            "gender" => ["required"],
            "occupation" => ["required"],
            "phone1" => ["required"],
            "address" => ["required"],
            "street" => ["required"],
            "branch_id" => ["required"],
            "type_id" => ["required"]
        ]);

        $borrower->update(array_merge($is_valid, [
            "email" => $request->input("email"),
            "phone2" => $request->input("phone2"),
            "dob" => $request->input("dob"),
            "business_address" => $request->input("business_address"),
            "house_number" => $request->input("house_number"),
            "source_income" => $request->input("source_income"),
            "sheha_name" => $request->input("sheha_name"),
            "sheha_phone" => $request->input("sheha_phone"),
            "sheha_email" => $request->input("sheha_email"),
            "kin_name" => $request->input("kin1_name"),
            "kin_address" => $request->input("kin1_address"),
            "kin_phone" => $request->input("kin1_phone"),
            "kin_relation" => $request->input("kin1_relation"),
            "kin2_name" => $request->input("kin2_name"),
            "kin2_address" => $request->input("kin2_address"),
            "kin2_phone" => $request->input("kin2_phone"),
            "kin2_relation" => $request->input("kin2_relation"),
            "user_id" => Auth::id(),
        ]));

        return redirect()->route("borrower.index")->with("success", "Borrower updated");
    }


    public function destroy(Borrower $borrower)
    {
        $borrower->delete();
        return redirect()->back()->with("success", "Borrower deleted");
    }

    public function attach_product(Borrower $borrower, Request $request)
    {
        $product = Product::find($request->product_id);
        BorrowerProduct::create([
            'borrowers_id' => $borrower->id,
            'products_id'  => $product->id,
            'account_no' => rand(100,6250)
        ]);

        return redirect()->back()->with('success', 'Product Added to Borrower');
    }
}
