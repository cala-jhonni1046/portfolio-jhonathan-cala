<?php

namespace App\Http\Controllers;

use App\Mail\ContactoRecibido;
use App\Models\Contacto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'asunto' => ['required', 'string', 'max:255'],
            'mensaje' => ['required', 'string', 'max:5000'],
        ]);

        $contacto = Contacto::create($validated);

        defer(function () use ($contacto): void {
            try {
                $destinatario = config('mail.contact_to');
                $resendKey = config('services.resend.key');

                if (! $destinatario || $destinatario === 'tu_correo@ejemplo.com') {
                    Log::warning('No se envió el correo de contacto porque MAIL_TO_ADDRESS no está configurado.');

                    return;
                }

                if (config('mail.default') === 'resend' && (! $resendKey || $resendKey === 're_tu_api_key_aqui')) {
                    Log::warning('No se envió el correo de contacto porque RESEND_KEY aún tiene el valor placeholder.');

                    return;
                }

                Mail::to($destinatario)->send(new ContactoRecibido($contacto));
            } catch (Throwable $e) {
                Log::error('Error al enviar el correo de contacto: '.$e->getMessage(), [
                    'contacto_id' => $contacto->id,
                    'exception' => $e,
                ]);
            }
        });

        return redirect()->to(route('inicio').'#contacto')->with('success', '¡Mensaje enviado correctamente!');
    }
}
