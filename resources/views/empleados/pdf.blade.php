<div class="container">     
    <h1>Datos del Empleado</h1>     
    <p><strong>Documento:</strong> {{ $empleado->numero_documento }}
</p>     
<p>
    <strong>Nombre:</strong> {{ $empleado->nombres_apellidos }}
</p> 
    <!-- Render the Base64 image -->
    <img src="{{ $qrCode }}" alt="Generated QR Code">
</div>