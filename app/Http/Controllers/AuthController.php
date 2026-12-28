<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
	{
		return view('login');
	}

	public function login(\Illuminate\Http\Request $request)
	{
		$credentials = $request->validate([
			'email' => 'required|email',
			'password' => 'required',
		]);

		if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
			$request->session()->regenerate();
			return redirect('/customers')->with('success', 'Welcome back!');
		}

		return back()->with('error', 'Email or password is incorrect.')->onlyInput('email');
	}

	public function logout(\Illuminate\Http\Request $request)
	{
		\Illuminate\Support\Facades\Auth::logout();
		$request->session()->invalidate();
		$request->session()->regenerateToken();

		return redirect('/login');
	}
}
