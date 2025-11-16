<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use Illuminate\Http\Request;

class EspacioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $espacios= Espacio::paginate(10);
        return view('espacios.index',compact('espacios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('espacios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $espacio=new Espacio();
        $data =$request->validate([
            'nombre'=>'required|string|max:255',
            'tipo' =>'required|string|max:255',
            'ubicacion' =>'required|string|max:255',
            'capacidad'=> 'required|integer|min:1'
        ]);
        $espacio::create($data);
        return redirect()->route('espacios.index')->with('ok','Espacio creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $espacio =Espacio::findOrFail($id);
        return view('espacios.edit',compact('espacio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $espacio = \App\Models\Espacio::findOrFail($id);
        {
            $data =$request->validate([
            'nombre'=>'required|string|max:255',
            'tipo' =>'required|string|max:255',
            'ubicacion' =>'required|string|max:255',
            'capacidad'=> 'required|integer|min:1'
        ]);
        $espacio->update($data);
        return redirect()->route('espacios.index')->with('ok','Espacio actualizado correctamente');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $espacio = \App\Models\Espacio::findOrFail($id);

        $espacio->delete();
        return redirect()->route('espacios.index')->with('ok','Espacio eliminado.');
    }
}
