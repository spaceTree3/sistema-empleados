@extends('adminlte::page')
@section('content')
<form 
    method="POST" 
    action="@if(isset($empleado)){{route('empleados.update',$empleado->id)}}
            @else{{route('empleados.store')}}
            @endif"
>
@csrf 
@if(isset($empleado))
@method('PUT')
@endif
<input type="text" name="numero_documento" value="{{ $empleado->numero_documento ?? '' }}" required>
<input type="text" name="nombres_apellidos" value="{{$empleado->nombres_apellidos ?? ''}}" required>
<input type="text" name="telefono" value="{{$empleado->telefono ?? ''}}" required>
<button type="submit">Guardar</button>
</form>
@endsection