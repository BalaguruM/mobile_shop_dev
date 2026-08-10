<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use Hash;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function store123(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);
       // dd($request->all());
        $remember = $request->boolean('remember');
        $user = User::where('email', $request->email)->first();
       
        if(!$user) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }
        if (! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }
        Auth::login($user, $remember);
/*   if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        } */
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }


    public function store1(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');
      
        $user = User::where('email', $request->email)->first();
 
        if(!$user) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }
        if (!Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // $request->session()->regenerate();

        return redirect()->intended('/');
    }
    public function store(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        Auth::login($user, $remember);

        $request->session()->regenerate();

        return redirect()->intended('/');
    }
    /**
     * Log the user out.
     */
    public function destroy8787(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function destroy(Request $request)
   {
       Auth::guard('web')->logout();

       $request->session()->invalidate();
       $request->session()->regenerateToken();

       return redirect('/login');
   }
}