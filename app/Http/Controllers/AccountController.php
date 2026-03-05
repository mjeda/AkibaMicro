<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        return view("accounts.index", [
            "accounts" => Account::with(["user", "branch"])->paginate(10)
        ]);
    }

    public function create()
    {
        return view("accounts.create")->with([
            "branches" => Branch::all(),
            "users" => User::all(),
            "accounts" => Account::all(),
        ]);
    }

    public function store(Request $request)
    {
        $is_valid = $this->validate($request, [
            "name" => ["required"],
            "category" => ["required"],
            "branch_id" => ["required"]
        ]);

        Account::create(array_merge($is_valid, [
            "code" => $request->input("code"),
            "user_id" => Auth::id(),
            "group" => $request->input("group")
        ]));

        return redirect()->route("account.index")->with("success", "Account created");
    }

    public function edit(Account $account)
    {
        return view("accounts.edit")->with([
            "branches" => Branch::all(),
            "users" => User::all(),
            "accounts" => Account::all(),
            "account" => $account
        ]);
    }

    public function update(Request $request, Account $account)
    {
        $is_valid = $this->validate($request, [
            "name" => ["required"],
            "category" => ["required"],
            "branch_id" => ["required"]
        ]);

        $account->update(array_merge($is_valid, [
            "code" => $request->input("code"),
            "user_id" => Auth::id(),
            "group" => $request->input("group")
        ]));

        return redirect()->route("account.index")->with("success", "Account updated");
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->back()->with("success", "Account deleted");
    }
}
