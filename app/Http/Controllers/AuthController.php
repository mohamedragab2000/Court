<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

     public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        // Role-based redirection
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.users.index'); // admin route
        } else {
            return redirect()->route('user.profile');     // ordinary user route
        }
    }

    return back()->withErrors([
        'email' => 'Email or password is incorrect.',
    ]);
}

     public function showRegisterForm()
    {
        return view('auth.register');
    }
    public function register(StoreUserRequest $request)
        {

             $data = $request->validated();

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('images/users'), $imageName);
                $data['image'] = $imageName;
            } else {
                $data['image'] = 'default.png';
            }


        $user = User::create([
            'first_name'   => $data['first_name'],
            'last_name'    => $data['last_name'],
            'email'        => $data['email'],
            'phone_number' => $data['phone_number'] ?? null,
            'address'      => $data['address'] ?? null,
            'country'      => $data['country'] ?? null,
            'city'         => $data['city'] ?? null,
            'password'     => bcrypt($data['password']),
            'DOB'          => $data['DOB'] ?? null,
            'image'        => $data['image'],
             'role'         => 'user'
        ]);

         Auth::login($user);

         return redirect()->route('user.profile')->with('success', 'User created successfully.');



    }

     public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.form');
    }

}