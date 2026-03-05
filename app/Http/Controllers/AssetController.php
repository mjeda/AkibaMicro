<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Branch;
use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    public function index()
    {
        return view("assets.index")->with([
            "assets" => Asset::with(["branch", "category", "location", "department"])->paginate(10),
        ]);
    }

    public function create()
    {
        return view("assets.create")->with([
            "departments" => Option::where("type", "asset department")->get(),
            "categories" => Option::where("type", "asset category")->get(),
            "locations" => Option::where("type", "asset location")->get(),
            "branches" => Branch::all(),
        ]);
    }


    public function store(Request $request)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"],
            "department" => ["required"],
            "location" => ["required"],
            "category" => ["required"],
            "branch" => ["required"],
        ]);

        Asset::create([
            "name" => $request->input("name"),
            "category_id" => $request->input("category"),
            "location_id" => $request->input("location"),
            "department_id" => $request->input("department"),
            "branch_id" => $request->input("branch"),
            "user_id" => Auth::id(),
        ]);
        return redirect()->route("asset.index")->with("success", "Asset created");
    }

    public function edit(Asset $asset)
    {
        return view("assets.edit")->with([
            "departments" => Option::where("type", "asset department")->get(),
            "categories" => Option::where("type", "asset category")->get(),
            "locations" => Option::where("type", "asset location")->get(),
            "branches" => Branch::all(),
            "asset" => $asset,
        ]);
    }

    public function update(Request $request, Asset $asset)
    {
        $is_valid = $this->validate($request,[
            "name" => ["required"],
            "department" => ["required"],
            "location" => ["required"],
            "category" => ["required"],
            "branch" => ["required"],
        ]);

        $asset->update([
            "name" => $request->input("name"),
            "category_id" => $request->input("category"),
            "location_id" => $request->input("location"),
            "department_id" => $request->input("department"),
            "branch_id" => $request->input("branch"),
        ]);
        return redirect()->route("asset.index")->with("success", "Asset updated");
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->back()->with("success", "Asset deleted");
    }
}
