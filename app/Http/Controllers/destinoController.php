<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destino;

class destinoController extends Controller
{
    public function index()
    {
        $destinos = Destino::all();
        return view('destinos', compact('destinos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'ciudad' => 'required',
            'pais' => 'required',
            'direccion' => 'required',
            'imagenes' => 'array'
        ]);

        $rutas = [];

        if($request->hasFile('imagenes')) {
            foreach ($request->file('imagenes') as $imagen) {
                $ruta = $imagen->store( 'destinos', 'public');
                $rutas[] = $ruta;
            }
        }

        destino::create([
            'nombre' => $request->nombre,
            'ciudad' => $request->ciudad,
            'pais' => $request->pais,
            'direccion' => $request->direccion,
            'imagenes' => $rutas
        ]);

        return redirect()->route('destinos.index')->with('success', 'Destino creado exitosamente.');
    }
}
