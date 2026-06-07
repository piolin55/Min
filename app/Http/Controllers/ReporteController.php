<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporte;

class ReporteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string',
            'descripcion' => 'required|string',
            'imagen' => 'nullable|image'
        ]);

        $reporte = new Reporte();

        $reporte->titulo = $request->titulo;
        $reporte->descripcion = $request->descripcion;

        // 📸 IMAGEN
        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $path = $file->store('reportes', 'public');
            $reporte->imagen = $path;
        }

        $reporte->save();

        return response()->json([
            'status' => true,
            'reporte' => $reporte
        ], 201);
    }
}
