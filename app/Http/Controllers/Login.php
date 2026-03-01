<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Login extends Controller
{
    public function LoginView() {
        return view("login");
    }

    public function ProcesLogin(Request $req) {
        $req->validate([
            "username" => "required|string",
            "password" => "required|string"
        ]);

        if (Auth::attempt(["name" => $req->username, "password" => $req->password])) {
            $req->session()->regenerate();
            return redirect()->route("home");
        }

        return back()->withErrors([
            "username" => "Username atau password salah",
        ])->onlyInput("username");
    }

    public function logout(Request $req) {
        Auth::logout();
        $req->session()->invalidate();
        $req->session()->regenerateToken();
        return redirect()->route("login");
    }
}
