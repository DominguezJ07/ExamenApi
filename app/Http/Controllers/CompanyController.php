<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\companies;

class CompaniesController extends Controller
{
    public function index()
    {
        $companies = companies::all();
        return response()->json($companies);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombreempresa' => 'required|max:255',
        ]);

        $company = companies::create($request->all());
        return response()->json($company, 201);
    }

    public function show($id)
    {
        $company = companies::findOrFail($id);
        return response()->json($company);
    }

    public function update(Request $request, companies $company)
    {
        $request->validate([
            'nombreempresa' => 'required|max:255',
        ]);

        $company->update($request->all());
        return response()->json($company);
    }

    public function destroy(companies $company)
    {
        $company->delete();
        return response()->json(null, 204);
    }
}
