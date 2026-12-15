<?php

namespace App\Http\Controllers;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function store (LoginRequest $request){
        $login = $request->validated('login');
        $password = $request->validated('password');

        if(filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $column = 'email';
        } else {
            $cleaned = preg_replace('/[\s-]+/', "", $login);

            if(preg_match('/^\+?\d+$/', $cleaned)) {
                $column = 'phone_number';
                $login = preg_replace('/^0/', '+234', $cleaned);
                $login = preg_replace('/^234/', '+234', $login);
            } else {
                $column = 'username';
            }
        }

        $credentials = [$column => $login, 'password' => $password];

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            if($request->user()->isAdmin()){
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard')->with('success', 'You are now logged in.');
        } else {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->onlyInput('login');
        }

    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login')->with('success', 'You have been logged out.');
    }
}
