<x-mail::message>
# Actualización de tu cita

Hola {{ $cita->nombre_contacto }}, el estado de tu cita cambió.

**Folio:** {{ $cita->folio }}  
**Auto:** {{ $cita->auto->modelo->marca->nombre }} {{ $cita->auto->modelo->nombre }}  
**Fecha:** {{ $cita->fecha->format('d/m/Y H:i') }}  
**Nuevo estado:** {{ ucfirst($cita->estatus) }}

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>