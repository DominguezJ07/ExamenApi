<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company_graduates; // Tu modelo actual
// También podrías usar los modelos relacionados:
// use App\Models\companies;
// use App\Models\graduates;

class CompanyGraduatesController extends Controller
{
    /**
     * Obtener todas las relaciones empresa-egresado
     */
    public function index()
    {
        $company_graduates = Company_graduates::all();
        return response()->json($company_graduates);
    }

    /**
     * Crear una nueva relación empresa-egresado
     */
    public function store(Request $request)
    {
        $request->validate([
            'idempresa' => 'required|integer|exists:empresasegresado,idempresa', // Verificar que la empresa existe
            'degresado' => 'required|integer|exists:egresado,degresado', // Verificar que el egresado existe
            'actua' => 'nullable|string|max:5', // Campo opcional según tu BD
        ]);

        $company_graduate = Company_graduates::create($request->all());
        return response()->json($company_graduate, 201);
    }

    /**
     * Mostrar una relación específica
     */
    public function show($id)
    {
        $company_graduate = Company_graduates::findOrFail($id);
        return response()->json($company_graduate);
    }

    /**
     * Actualizar una relación existente
     */
    public function update(Request $request, Company_graduates $company_graduate)
    {
        $request->validate([
            'idempresa' => 'sometimes|required|integer|exists:empresasegresado,idempresa',
            'degresado' => 'sometimes|required|integer|exists:egresado,degresado',
            'actua' => 'nullable|string|max:5',
        ]);

        $company_graduate->update($request->all());
        return response()->json($company_graduate);
    }

    /**
     * Eliminar una relación
     */
    public function destroy(Company_graduates $company_graduate)
    {
        $company_graduate->delete();
        return response()->json(null, 204);
    }
}