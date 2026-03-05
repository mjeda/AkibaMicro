<?php

namespace App\Http\Controllers;

use App\Models\Option;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OptionController extends Controller
{
    public function index()
    {
        return view("options.index")->with([
            "options" => Option::paginate(10),
        ]);
    }

    public function create()
    {
        return view("options.create");
    }

    public function store(Request $request)
    {
        $is_valid = $this->validate($request,[
            "type" => ["required"],
            "value" => ["required"]
        ]);

        Option::create(array_merge($is_valid, ["user_id" => Auth::id()]));
        return redirect()->route("option.index")->with("success", "Option created");
    }

    public function show($id)
    {
        //
    }

    public function edit(Option $option)
    {
        return view("options.edit")->with("option", $option);
    }

    public function update(Request $request, Option $option)
    {
        $is_valid = $this->validate($request,[
            "type" => ["required"],
            "value" => ["required"]
        ]);

        $option->update($is_valid);
        return redirect()->route("option.index")->with("success", "Option updated");
    }

    public function destroy(Option $option)
    {
        $option->delete();
        return redirect()->back()->with("success", "Option deleted");

    }
}
