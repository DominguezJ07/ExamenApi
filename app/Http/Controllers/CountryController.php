<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\countries;

class CountriesController extends Controller
{
    public function index()
    {
        $countries = countries::all();
        return response()->json($countries);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
        ]);

        $country = countries::create($request->all());
        return response()->json($country, 201);
    }

    public function show($id)
    {
        $country = countries::findOrFail($id);
        return response()->json($country);
    }

    public function update(Request $request, countries $country)
    {
        $request->validate([
            'nombre' => 'required|max:255',
        ]);

        $country->update($request->all());
        return response()->json($country);
    }

    public function destroy(countries $country)
    {
        $country->delete();
        return response()->json(null, 204);
    }

    public function getDepartments($id)
    {
        $country = countries::with('departments')->findOrFail($id);
        return response()->json($country->departments);
    }
}