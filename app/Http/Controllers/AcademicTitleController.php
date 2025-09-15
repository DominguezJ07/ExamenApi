<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\academic_titles;

class AcademicTitlesController extends Controller
{
    public function index()
    {
        $academic_titles = academic_titles::all();
        return response()->json($academic_titles);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombretitulo' => 'required|max:255',
        ]);

        $academic_title = academic_titles::create($request->all());
        return response()->json($academic_title, 201);
    }

    public function show($id)
    {
        $academic_title = academic_titles::findOrFail($id);
        return response()->json($academic_title);
    }

    public function update(Request $request, academic_titles $academic_title)
    {
        $request->validate([
            'nombretitulo' => 'required|max:255',
        ]);

        $academic_title->update($request->all());
        return response()->json($academic_title);
    }

    public function destroy(academic_titles $academic_title)
    {
        $academic_title->delete();
        return response()->json(null, 204);
    }
}