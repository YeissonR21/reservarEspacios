<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reservas=Reserva::paginate(10);
        return view('reservas.index',compact('reservas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $espacios = Espacio::orderBy('nombre')->get();
        return view('reservas.create',compact('espacios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $reserva=new Reserva();
        $data=$request->validate([
            'solicitante'=>'required|string|max:255',
            'fecha' =>'required|date',
            'hora_inicio' =>'required|date_format:H:i',
            'hora_fin'=>'required|date_format:H:i',
            'motivo'=>'nullable|string',
            'espacio_id'=>'required|exists:espacios,id'
        ]);
        $reserva::create($data);
        return redirect()->route('reservas.index')->with('ok','Reserva creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\Response
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $reserva =Reserva::findOrFail($id);
        $espacios=Espacio::orderBy('nombre')->get();
        {
            return view('reservas.edit',compact('reserva','espacios'));
        }
    }

    /** 
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $reserva = \App\Models\Reserva::findOrFail($id);
        {
            $data=$request->validate([
                'solicitante'=>'required|string|max:255',
                'fecha' =>'required|date',
                'hora_inicio' =>'required|date_format:H:i',
                'hora_fin'=>'required|date_format:H:i',
                'motivo'=>'nullable|string',
                'espacio_id'=>'required|exists:espacios,id'
            ]);
            $reserva = Reserva::findOrFail($id);
            $reserva->update($data);
            return redirect()->route('reservas.index')->with('ok','Reserva actualizada correctamente.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reserva = \App\Models\Reserva::findOrFail($id);
        $reserva->delete();
        return redirect()->route('reservas.index')->width('ok','Reserva eliminada.');
    }
}
