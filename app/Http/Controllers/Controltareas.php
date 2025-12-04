<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tareas; 
use App\Http\Controllers\Controller;  

class Controltareas extends Controller
{
    public function index()
    {
        $tareas = Tareas::all();
        return response()->json($tareas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_limite' => 'required|date',
        ]);

        $tarea = Tareas::create($request->all());

        return response()->json([
            'message' => 'Tarea creada exitosamente',
            'tarea' => $tarea
        ], 201);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_limite' => 'required|date',
        ]);

        $tarea = Tareas::find($id);

        if (!$tarea) {
            return response()->json(['error' => 'Tarea no encontrada'], 404);
        }

        $tarea->update($request->all());

        return response()->json([
            'message' => 'Tarea actualizada exitosamente',
            'tarea' => $tarea
        ]);
    }

    public function destroy($id)
    {
        $tarea = Tareas::find($id);

        if (!$tarea) {
            return response()->json(['error' => 'Tarea no encontrada'], 404);
        }

        $tarea->delete();

        return response()->json([
            'message' => 'Tarea eliminada exitosamente'
        ]);
    }
}