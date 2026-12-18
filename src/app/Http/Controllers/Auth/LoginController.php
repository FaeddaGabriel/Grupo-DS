<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function exibirLogin()
    {
        return view("auth.login");
    }

    public function fazerLogin(Request $request)
    {
        $credentials = $request->validate([
            "email" => "required|email|max:255",
            "password" => "required|string",
        ]);
        $key =
            "login:" .
            hash(
                "sha256",
                Str::lower($credentials["email"]) . "|" . $request->ip(),
            );

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return redirect()
                ->route("login")
                ->withErrors([
                    "login" =>
                        "Muitas tentativas. Aguarde " .
                        RateLimiter::availableIn($key) .
                        " segundos.",
                ])
                ->withInput($request->only("email"));
        }

        if (Auth::attempt($credentials)) {
            RateLimiter::clear($key);
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->nivel_acesso == 0) {
                return redirect()
                    ->route("dashboard")
                    ->with("success", "Login realizado com sucesso!");
            } else {
                return redirect("/")->with(
                    "success",
                    "Login realizado com sucesso!",
                );
            }
        }

        RateLimiter::hit($key, 60);

        return redirect()
            ->route("login")
            ->withErrors(["login" => "Credenciais inválidas."])
            ->withInput($request->only("email"));
    }

    public function fazerLogOut(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect("/")->with("success", "Logout realizado com sucesso!");
    }
}
