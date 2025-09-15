<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\graduates;

class GraduatesController extends Controller
{
    public function index()
    {
        $graduates = graduates::with([
            'cities', 
            'departments', 
            'countries',
            'knowledge_areas',
            'academic_titles'
        ])->get();
        return response()->json($graduates);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'correo' => 'required|email|unique:graduates,correo',
            'telefono' => 'nullable|max:50',
            'direccion' => 'nullable|max:150',
            'fechanacimiento' => 'nullable|date',
            'fechaegresado' => 'nullable|date',
            'modalidadgrado' => 'nullable|max:255',
            'idciudad' => 'nullable|exists:cities,idciudad',
            'iddepartamento' => 'nullable|exists:departments,iddepartamento',
            'idpais' => 'nullable|exists:countries,idpais',
        ]);

        $graduate = graduates::create($request->all());
        return response()->json($graduate, 201);
    }

    public function show($id)
    {
        $graduate = graduates::with([
            'cities', 
            'departments', 
            'countries',
            'knowledge_areas',
            'academic_titles',
            'companies'
        ])->findOrFail($id);
        return response()->json($graduate);
    }

    public function update(Request $request, graduates $graduate)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'correo' => 'required|email|unique:graduates,correo,' . $graduate->idegresado . ',idegresado',
            'telefono' => 'nullable|max:50',
            'direccion' => 'nullable|max:150',
            'fechanacimiento' => 'nullable|date',
            'fechaegresado' => 'nullable|date',
            'modalidadgrado' => 'nullable|max:255',
            'idciudad' => 'nullable|exists:cities,idciudad',
            'iddepartamento' => 'nullable|exists:departments,iddepartamento',
            'idpais' => 'nullable|exists:countries,idpais',
        ]);

        $graduate->update($request->all());
        return response()->json($graduate);
    }

    public function destroy(graduates $graduate)
    {
        $graduate->delete();
        return response()->json(null, 204);
    }

    public function assignKnowledgeArea(Request $request, $graduateId)
    {
        $request->validate([
            'knowledge_area_ids' => 'required|array',
            'knowledge_area_ids.*' => 'exists:knowledge_areas,idareaconocimiento',
        ]);

        $graduate = graduates::findOrFail($graduateId);
        $graduate->knowledge_areas()->sync($request->knowledge_area_ids);

        return response()->json(['message' => 'Knowledge areas assigned successfully']);
    }

    public function assignAcademicTitle(Request $request, $graduateId)
    {
        $request->validate([
            'academic_title_ids' => 'required|array',
            'academic_title_ids.*' => 'exists:academic_titles,idtituloacademico',
        ]);

        $graduate = graduates::findOrFail($graduateId);
        $graduate->academic_titles()->sync($request->academic_title_ids);

        return response()->json(['message' => 'Academic titles assigned successfully']);
    }

    public function getByLocation(Request $request)
    {
        $query = graduates::query();

        if ($request->has('country_id')) {
            $query->where('idpais', $request->country_id);
        }
        
        if ($request->has('department_id')) {
            $query->where('iddepartamento', $request->department_id);
        }
        
        if ($request->has('city_id')) {
            $query->where('idciudad', $request->city_id);
        }

        $graduates = $query->with(['cities', 'departments', 'countries'])->get();
        return response()->json($graduates);
    }
}
