<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return view('users.index', [
            'users' => User::with(["branch"])->paginate(10)
        ]);
    }

    public function create()
    {
        return view('users.create')->with([
            "branches" => Branch::all(),
            "roles" => Role::all()
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validate($request, [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ["required"]
        ]);
        $data['password'] = Hash::make($request->input('password'));
        $user = User::create(array_merge($data, ["branch_id", $request->input("branch")]));
        $user->assignRole($request->input('role'));

        return redirect()->route('user.index')->with('success', 'User account created');
    }

    public function edit(User $user)
    {
        return view('users.edit')->with([
            "branches" => Branch::all(),
            "roles" => Role::all(),
            "user" => $user
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->validate($request, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            "role" => ["required"]
        ]);
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->branch_id == $request->input("branch");
        if ($request->filled('password')) {
            $this->validate($request, [
                'password' => ['required', 'string', 'min:8', 'confirmed']
            ]);
            $user->password = Hash::make($request->input('password'));
        }
        $user->update();

        $user->syncRoles($request->input("role"));
        return redirect()->route('user.index')->with('success', 'User account updated');
    }

    public function deleteById(User $user){
        //DELETE ONLY OF USER HAS NO ACTIVITY
//        $delete = $user->delete();
        // if ($delete){
        //     $_users = User::all();
        //     foreach ($_users as $_user){
        //         foreach ($_user->permissions as $userPermission){
        //             if ($userPermission->name == "See User Notification")
        //                 notification::send($_user, new UserNotification($user->username, "has been deleted"));
        //         }
        //     }
        // }
        return redirect()->route('user.index')->with('success', 'User account deleted');
    }

    public function showPermission(User $user){
        return view('users.permissions', [
            'user' => $user,
            'groups' => Permission::distinct()->get("group"),
            'permissions' => Permission::all(),
        ]);
    }

    public function storePermission(Request $request, User $user){
        $user->syncPermissions();
        $user->givePermissionTo([$request->input('permissions')]);
        // if ($change){
        //     $_users = User::all();
        //     foreach ($_users as $_user){
        //         foreach ($_user->permissions as $userPermission){
        //             if ($userPermission->name == "See User Notification"){
        //                 Notification::send($_user, new UserNotification($user->username, "permission has been changed"));
        //             }
        //         }
        //     }
        // }

        return redirect()->route('user.index')->with('success', 'Successfully Sync User ' . $user->name . ' permissions');
    }

    public function profile(){
        return view("users.profile");
    }

    public function changePassword()
    {
        return view("users.change-password");
    }

    public function resetPassword(Request $request){
        $this->validate($request, [
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6'],
            'confirm_password' => 'same:new_password'
        ]);

        if (!(Hash::check($request->get('current_password'), Auth::user()->password))) {
            return redirect()->back()->with('warning', ' You current password not match with our records. Please try again');
        }
        if (strcmp($request->input('current_password'), $request->input('new_password')) == 0) {
            return redirect()->back()->with('warning', ' New password can not be same as your current password. Please try again');
        }

        //Change password
        $user = Auth::user();
        $user->password = Hash::make($request->input('new_password'));
//        $user->last_login = Carbon::now();
        $user->save();
        return redirect()->back()->with('success', 'Password changed!');
    }

    public function changeProfile(Request $request){
        $this->validate($request, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);
        $user = Auth::user();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->update();

        return redirect()->back()->with('success', 'User Account updated');
    }
}
