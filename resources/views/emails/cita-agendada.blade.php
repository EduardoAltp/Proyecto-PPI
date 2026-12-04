<x-mail::message>
# Cita agendada

Hola {{ $cita->nombre_contacto }}, recibimos tu solicitud.

**Folio:** {{ $cita->folio }}
**Auto:** {{ $cita->auto->modelo->marca->nombre }} {{ $cita->auto->modelo->nombre }}
**Fecha:** {{ $cita->fecha->format('d/m/Y H:i') }}

Si necesitas reprogramar o cancelar, hazlo desde tu cuenta.

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>