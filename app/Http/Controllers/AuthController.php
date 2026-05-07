<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthLoginRequest;
use App\Models\User;
use App\Http\Requests\AuthRegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login_index()
    {
        return view('login');
    }

    public function login(AuthLoginRequest $request)
    {
        if(Auth::attempt($request->validated()))
        {
            session()->flash('ok', 'Good morning');
            return to_route('home');
        }
        session()->flash('error', 'Что-то пошло не так');
        return back();
    }

    public function register(AuthRegisterRequest $request)
    {
        $user = User::create($request->validated());
        if($user)
        {
            auth()->login($user);
            session()->flash('ok', 'Good morning');
            return to_route('home');
        }
        session()->flash('error', 'Что-то пошло не так');
        return back();
    }

    public function register_index()
    {
        return view('register');
    }

    public function logout()
    {
        session()->flash('ok', 'Good Buy');
        auth()->logout();

        return to_route ('home');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
