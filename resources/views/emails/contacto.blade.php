<x-mail::message>
# Nuevo mensaje de contacto

Has recibido un nuevo mensaje desde el formulario de tu portafolio web.

<x-mail::panel>
**Nombre:** {{ $contacto->nombre }}  
**Correo electrónico:** {{ $contacto->email }}  
**Asunto:** {{ $contacto->asunto }}  
**Fecha:** {{ $contacto->created_at?->format('d/m/Y H:i') ?? now()->format('d/m/Y H:i') }}
</x-mail::panel>

## Mensaje:

{{ $contacto->mensaje }}

<x-mail::button :url="'mailto:' . $contacto->email">
Responder a {{ $contacto->nombre }}
</x-mail::button>

Gracias,<br>
{{ config('app.name') }}
</x-mail::message>
