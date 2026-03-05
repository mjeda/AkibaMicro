<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        return view("branch.index", [
            "branches" => Branch::paginate(10)
        ]);
    }

    public function create()
    {
        return view("branch.create");
    }

    public function store(Request $request)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"],
            "location" => ["required"]
        ]);

        Branch::create($is_valid);
        return redirect()->route("branch.index")->with("success", "Branch created");
    }

    public function edit(Branch $branch)
    {
        return view("branch.edit", ["branch" => $branch]);
    }

    public function update(Request $request, Branch $branch)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"],
            "location" => ["required"]
        ]);

        $branch->update($is_valid);
        return redirect()->route("branch.index")->with("success", "Branch updated");
    }

    public function destroy(Branch $branch)
    {
        $branch->delete();
        return redirect()->back()->with("success", "Branch deleted");
    }
}
