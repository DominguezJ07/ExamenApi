<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\departments;

class DepartmentsController extends Controller
{
    public function index()
    {
        $departments = departments::with('countries')->get();
        return response()->json($departments);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'idpais' => 'required|exists:countries,idpais',
        ]);

        $department = departments::create($request->all());
        return response()->json($department, 201);
    }

    public function show($id)
    {
        $department = departments::with('countries')->findOrFail($id);
        return response()->json($department);
    }

    public function update(Request $request, departments $department)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'idpais' => 'required|exists:countries,idpais',
        ]);

        $department->update($request->all());
        return response()->json($department);
    }

    public function destroy(departments $department)
    {
        $department->delete();
        return response()->json(null, 204);
    }

    public function getByCountry($countryId)
    {
        $departments = departments::where('idpais', $countryId)->get();
        return response()->json($departments);
    }

    public function getCities($id)
    {
        $department = departments::with('cities')->findOrFail($id);
        return response()->json($department->cities);
    }
}