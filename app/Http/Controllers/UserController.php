<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    // for all users in my system
    public function index()
    {
        $users = User::all();
        return view('users.index' , compact('users'));
    }

     public function create()
    {
        return view('users.create');
    }


    public function store(StoreUserRequest $request)
        {

        $user = User::create([
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
            'country'      => $request->country,
            'city'         => $request->city,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password'     => bcrypt($request->password),
            'DOB'          => $request->DOB,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

     public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('users.profile', compact('user'));
    }


    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }


    public function update(StoreUserRequest $request, User $user)
    {
        $user->update([
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
            'country'      => $request->country,
            'city'         => $request->city,
            'password'     => bcrypt($request->password),
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'DOB'          => $request->DOB,
        ]);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }


}