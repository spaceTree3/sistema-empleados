<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use tbQuar\Facades\Quar;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados=Empleado::all();
        return view('empleados.index',compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('empleados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['numero_documento'=>'required|unique:empleados', 'nombres_apellidos'=>'required|string', 'telefono'=>'required|unique:empleados']);
        Empleado::create($request->all());
        return redirect()->route('empleados.index')->with('success','Empleado creado');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleado $empleado)
    {
        // Generate QR code and convert to base64
     $qrString = Quar::size(150)->generate('Empleado ID: ' . $empleado->id . ', Nombre: ' . $empleado->nombres_apellidos. ',Documento: ' . $empleado->numero_documento. ',Telefono: ' . $empleado->telefono);
     $qrImage = 'data:image/png;base64,' . base64_encode($qrString);

     $data = ['qrCode' => $qrImage];

     $pdf=PDF::loadView('empleados.pdf', compact('empleado'), $data); 
     return $pdf->stream('empleado_' . $empleado->id . '.pdf'); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $empleado=Empleado::find($id);
        return view('empleados.create', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleado $empleado)
    {
        $request->validate(
            [
                'numero_documento'=>'required|unique:empleados,numero_documento,' . $empleado->id,
                'nombres_apellidos'=> 'required|string', 
                'telefono'=>'required|unique:empleados,telefono,' . $empleado->id
            ]
            );
        $empleado->update($request->all()); 
        return redirect()->route('empleados.index')->with('success','Empleado actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();
        return redirect()->route('empleados.index')->with('success','Empleado eliminado');

    }
}
