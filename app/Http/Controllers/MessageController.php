<?php

namespace App\Http\Controllers;

use App\Jobs\SmsJob;
use App\Models\Borrower;
use App\Models\BorrowerProduct;
use App\Models\Branch;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        return view("messages.index")->with([
            "messages" => Message::with(["user", "branch"])->paginate(10),
        ]);
    }

    public function create()
    {
        return view("messages.create")->with([
            "branches" => Branch::all(),
        ]);
    }

    public function store(Request $request)
    {
        $is_valid = $this->validate($request,[
            "body" => ["required"],
            "branch" => ["required"],
        ]);

        Message::create([
            "subject" => $request->input("subject"),
            "body" => $request->input("body"),
            "channel" => $request->input("channel"),
            "branch_id" => $request->input("branch"),
            "user_id" => Auth::id(),
        ]);

        //dispatch SMS
        $borrowers = Borrower::where('branch_id', $request->branch)->get();

        foreach ($borrowers as $borrower) {
            $number = '255' . substr($borrower->phone1, 1, 9);
            $this->dispatch(new SmsJob($request->input('body'), $number));
        }


        return redirect()->back()->with("success", "Message sent");
    }
}
