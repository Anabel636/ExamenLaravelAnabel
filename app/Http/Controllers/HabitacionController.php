<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habitacion;

class HabitacionController extends Controller
{
    public function index()
    {
        $habitaciones = Habitacion::all();
        return view('habitaciones.index', compact('habitaciones'));
    }

    public function create()
    {
        return view('habitaciones.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required',
            'piso' => 'required|numeric',
            'tipo' => 'required',
            'precio' => 'required|numeric',
            'foto' => 'image|mimes:jpeg,png,jpg'
        ]);

        $habitacion = new Habitacion();
        $habitacion->numero = $request->numero;
        $habitacion->piso = $request->piso;
        $habitacion->tipo = $request->tipo;
        $habitacion->precio = $request->precio;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $nombreArchivo = time() . '_' . $foto->getClientOriginalName();
            $rutaDestino = public_path('uploads/habitaciones');
            $foto->move($rutaDestino, $nombreArchivo);
            $habitacion->foto = 'uploads/habitaciones/' . $nombreArchivo;
        }

        $habitacion->save();

        return redirect()->route('habitaciones.index')
            ->with('mensaje', 'Habitación creada correctamente')
            ->with('icono', 'success');
    }

    public function edit($id)
    {
        $habitacion = Habitacion::findOrFail($id);
        return view('habitaciones.edit', compact('habitacion'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'numero' => 'required',
            'piso' => 'required|numeric',
            'tipo' => 'required',
            'precio' => 'required|numeric',
            'foto' => 'image|mimes:jpeg,png,jpg'
        ]);

        $habitacion = Habitacion::findOrFail($id);

        $habitacion->numero = $request->numero;
        $habitacion->piso = $request->piso;
        $habitacion->tipo = $request->tipo;
        $habitacion->precio = $request->precio;

        if ($request->hasFile('foto')) {

            if ($habitacion->foto && file_exists(public_path($habitacion->foto))) {
                unlink(public_path($habitacion->foto));
            }

            $foto = $request->file('foto');
            $nombreArchivo = time() . '_' . $foto->getClientOriginalName();
            $rutaDestino = public_path('uploads/habitaciones');
            $foto->move($rutaDestino, $nombreArchivo);
            $habitacion->foto = 'uploads/habitaciones/' . $nombreArchivo;
        }

        $habitacion->save();

        return redirect()->route('habitaciones.index')
            ->with('mensaje', 'Habitación actualizada correctamente')
            ->with('icono', 'success');
    }

    public function destroy($id)
    {
        $habitacion = Habitacion::findOrFail($id);

        if ($habitacion->foto && file_exists(public_path($habitacion->foto))) {
            unlink(public_path($habitacion->foto));
        }

        $habitacion->delete();

        return redirect()->route('habitaciones.index')
            ->with('mensaje', 'Habitación eliminada correctamente')
            ->with('icono', 'success');
    }
}
