<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $companies = $user->companies()->withCount('employees')->get();

        // Si es una petición web, devolver vista
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json($companies);
        }

        // Devolver vista para web
        return view('companies.index', compact('companies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'rfc' => 'nullable|string|max:20',
            'active' => 'boolean',
            'settings' => 'nullable|array',
        ]);

        $company = Company::create(array_merge($data, ['active' => $data['active'] ?? true]));
        $request->user()->companies()->attach($company->id, ['role' => 'company_admin']);

        // Si es una petición web, redirigir
        if (!$request->expectsJson() && !$request->is('api/*')) {
            return redirect()->route('companies.index')->with('success', 'Empresa creada exitosamente');
        }

        return response()->json($company, 201);
    }
}
