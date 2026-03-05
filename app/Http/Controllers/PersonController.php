<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Option;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PersonController extends Controller
{
    public function index()
    {
        return view("people.index")->with("people", Person::paginate(10));
    }

    public function create()
    {
        return view("people.create")->with([
            "branches" => Branch::all(),
            "relations" => Option::where("type", "people")->get()
        ]);
    }

    public function store(Request $request)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"],
            "address" => ["required"],
            "branch_id" => ["required"],
            "relation_id" => ["required"]
        ]);

        Person::create(array_merge($is_valid, [
            "phone" => $request->input("phone"),
            "permanent_address" => $request->input("permanent_address"),
            "house_number" => $request->input("house_number"),
            "remark" => $request->input("remark"),
            "user_id" => Auth::id()
        ]));
        return redirect()->route("person.index")->with("success", "Person created");
    }

    public function edit(Person $person)
    {
        return view("people.edit")->with([
            "branches" => Branch::all(),
            "relations" => Option::where("type", "people")->get(),
            "person" => $person
        ]);
    }

    public function update(Request $request, Person $person)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"],
            "address" => ["required"],
            "branch_id" => ["required"],
            "relation_id" => ["required"]
        ]);

        $person->update(array_merge($is_valid, [
            "phone" => $request->input("phone"),
            "permanent_address" => $request->input("permanent_address"),
            "house_number" => $request->input("house_number"),
            "remark" => $request->input("remark"),
            "user_id" => Auth::id()
        ]));
        return redirect()->route("person.index")->with("success", "Person updated");
    }

    public function destroy(Person $person)
    {
        $person->delete();
        return redirect()->back()->with("success", "Person deleted");
    }
}
