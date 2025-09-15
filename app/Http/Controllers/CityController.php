<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cities;

class CitiesController extends Controller
{
    public function index()
    {
        $cities = cities::with('departments')->get();
        return response()->json($cities);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'iddepartamento' => 'required|exists:departments,iddepartamento',
        ]);

        $city = cities::create($request->all());
        return response()->json($city, 201);
    }

    public function show($id)
    {
        $city = cities::with('departments')->findOrFail($id);
        return response()->json($city);
    }

    public function update(Request $request, cities $city)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'iddepartamento' => 'required|exists:departments,iddepartamento',
        ]);

        $city->update($request->all());
        return response()->json($city);
    }

    public function destroy(cities $city)
    {
        $city->delete();
        return response()->json(null, 204);
    }

    public function getByDepartment($departmentId)
    {
        $cities = cities::where('iddepartamento', $departmentId)->get();
        return response()->json($cities);
    }
}

