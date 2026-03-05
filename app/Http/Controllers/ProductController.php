<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\BorrowerProduct;
use App\Models\JournalEntry;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index($type)
    {
        return view("products.index")->with([
            "products" => Product::paginate(10)->where("type", $type),
            "type" => $type,
        ]);
    }

    public function create($type)
    {

        return view("products.create",[
            "accounts" => Account::whereIn('category',['Income Account', 'Current Liability', 'Current Asset'])->get(),
            "type" => $type
        ]);
    }

    public function store(Request $request, $type)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"]
        ]);
        $type == "loan" ? $interest_account = $request->profit_account : $interest_account = null;
        Product::create([
            "name" => $request->input("name"),
            "type" => $type,
            "interest_account" => $interest_account,
            "account_id" => $request->input("account"),
        ]);
        return redirect()->route("product.index", $type)->with("success", "Product created");
    }

    public function edit(Product $product)
    {
        return view("products.edit")->with([
            "product" => $product,
            "type" => $product->type,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"],
        ]);

        $product->update($is_valid);
        return redirect()->route("product.index", $product->type)->with("success", "Product updated");
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with("success", "Product deleted");
    }

    public function transaction_history($relation_id)
    {
        $relation = BorrowerProduct::find($relation_id);

        $entries =  JournalEntry::where('relation_id', $relation_id)->get();

        return view('products.partials.transaction_history', compact('entries'));
    }

    public function deposit_slip($entry_id)
    {
        $entry =  JournalEntry::find($entry_id);
        return view('printing.deposit_slip', compact('entry'));
    }
}
