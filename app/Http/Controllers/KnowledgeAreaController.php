<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\knowledge_areas;

class KnowledgeAreasController extends Controller
{
    public function index()
    {
        $knowledge_areas = knowledge_areas::all();
        return response()->json($knowledge_areas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombrearea' => 'required|max:255',
        ]);

        $knowledge_area = knowledge_areas::create($request->all());
        return response()->json($knowledge_area, 201);
    }

    public function show($id)
    {
        $knowledge_area = knowledge_areas::findOrFail($id);
        return response()->json($knowledge_area);
    }

    public function update(Request $request, knowledge_areas $knowledge_area)
    {
        $request->validate([
            'nombrearea' => 'required|max:255',
        ]);

        $knowledge_area->update($request->all());
        return response()->json($knowledge_area);
    }

    public function destroy(knowledge_areas $knowledge_area)
    {
        $knowledge_area->delete();
        return response()->json(null, 204);
    }

    public function getGraduates($id)
    {
        $knowledge_area = knowledge_areas::with('graduates')->findOrFail($id);
        return response()->json($knowledge_area->graduates);
    }
}
