@extends('adminlte::page')
@section('content')
<div class="container">
    <h1>Listado de Empleados</h1>
        <a href="{{ route('empleados.create') }}">Crear Empleado</a>
    <table class="table">
        <tr>
            <th>Documento</th>
            <th>Nombre</th>
            <th>Telefono</th>
            <th>Acciones</th>
        </tr>

        @foreach($empleados as $emp)
        <tr>
            <td>{{$emp->numero_documento}}</td>
            <td>{{$emp->nombres_apellidos}}</td>
            <td>{{$emp->telefono}}</td>
            <td>
                <a href="{{route('empleados.show',$emp->id)}}" target="_blank">PDF</a>
                <a href="{{ route('empleados.edit', $emp->id) }}">Editar</a>                 
>                 <form action="{{ route('empleados.destroy', $emp->id) }}" method="POST">
                         @csrf @method('DELETE')
                        <button type="submit">Eliminar</button>
                 </form>                                   
            </td>
        </tr>
        @endforeach                                    
    </table>
</div>
@endsection