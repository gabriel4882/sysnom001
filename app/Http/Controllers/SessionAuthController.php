<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Las credenciales no coinciden con nuestros registros.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $companies = auth()->user()->companies;
        if ($companies->count() > 1) {
            return redirect()->route('select-company');
        } elseif ($companies->count() === 1) {
            session(['selected_company_id' => $companies->first()->id]);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showCompanySelection()
    {
        $companies = auth()->user()->companies()->withCount('employees')->get();
        return view('auth.select-company', compact('companies'));
    }

    public function selectCompany(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
        ]);

        $company = auth()->user()->companies()->findOrFail($request->company_id);
        session(['selected_company_id' => $company->id]);

        return redirect()->route('dashboard');
    }
}
