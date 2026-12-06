<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class GeminiChatService
{
    /**
     * Send a message and conversation history to Google Gemini and return the assistant reply.
     *
     * @param  array<int, array{role: string, text: string}>  $history
     */
    public function ask(string $message, array $history = []): string
    {
        try {
            return $this->askGemini($message, $history);
        } catch (Throwable $e) {
            Log::warning('Usando respuesta local del asistente por fallo en Gemini API: '.$e->getMessage());

            return $this->getLocalFallbackReply($message);
        }
    }

    /**
     * Call Google Gemini API with configured API key.
     *
     * @param  array<int, array{role: string, text: string}>  $history
     */
    protected function askGemini(string $message, array $history = []): string
    {
        $apiKey = trim((string) config('services.gemini.api_key'));

        if ($apiKey === '') {
            throw new RuntimeException('La clave GEMINI_API_KEY no está configurada.');
        }

        $configuredModel = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $modelsToTry = array_values(array_unique([$configuredModel, 'gemini-2.5-flash', 'gemini-3.8-flash', 'gemini-2.5-pro']));

        $contents = [];

        foreach (array_slice($history, -10) as $turn) {
            $role = ($turn['role'] ?? 'user') === 'model' ? 'model' : 'user';
            $text = trim((string) ($turn['text'] ?? ''));

            if ($text !== '') {
                $contents[] = [
                    'role' => $role,
                    'parts' => [
                        ['text' => $text],
                    ],
                ];
            }
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $message],
            ],
        ];

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $this->getSystemInstruction()],
                ],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.6,
                'maxOutputTokens' => 450,
            ],
        ];

        $lastError = null;

        foreach ($modelsToTry as $model) {
            $endpoint = sprintf(
                'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
                $model,
                urlencode($apiKey)
            );

            try {
                $response = Http::timeout(8)
                    ->withOptions(['force_ip_resolve' => 'v4'])
                    ->acceptJson()
                    ->post($endpoint, $payload);

                if ($response->successful()) {
                    $reply = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));

                    if ($reply !== '') {
                        return $reply;
                    }
                }

                $status = $response->status();
                $errorMessage = (string) data_get($response->json(), 'error.message', $response->body());
                $lastError = "HTTP {$status}: {$errorMessage}";

                if ($status === 404) {
                    continue;
                }

                break;
            } catch (Throwable $e) {
                $lastError = $e->getMessage();
                Log::error('Excepción al consultar Gemini API: '.$lastError);

                break;
            }
        }

        Log::error('Fallo en respuesta de Gemini API', ['detail' => $lastError]);

        throw new RuntimeException('No se pudo obtener respuesta de Gemini en este momento.');
    }

    /**
     * Intelligent local knowledge-base response when Gemini API key is invalid or unreachable.
     */
    protected function getLocalFallbackReply(string $message): string
    {
        $q = mb_strtolower($message, 'UTF-8');

        if (preg_match('/(hola|buenos|buenas|saludos|quien eres|quién sos|que eres)/u', $q)) {
            return '¡Hola! Soy el asistente virtual de Jonatan Cala, Desarrollador Full Stack en Mendoza, Argentina. Puedo contarte qué sabe hacer, sus proyectos destacados, las tecnologías que domina, su experiencia laboral o cómo contactarlo. ¿Qué te gustaría saber?';
        }

        if (preg_match('/(cv|curriculum|currículum|hoja de vida|resume|descargar)/u', $q)) {
            return 'Podés descargar el currículum de Jonatan Cala en formato PDF (en Español o en Inglés) desde el botón "Descargar CV" en la sección de inicio (arriba de todo en esta página).';
        }

        if (preg_match('/(contacto|contactar|correo|email|mail|telefono|teléfono|whatsapp|wsp|rapido|rápido|linkedin|github|ubicacion|ubicación|donde vive|mendoza)/u', $q)) {
            return 'Para comunicarte rápido con Jonatan Cala podés escribirle directo por WhatsApp al +54 9 261 213-6410 (desde el ícono de WhatsApp arriba o en la sección Contacto), enviarle un correo a calajhonni@gmail.com o usar el formulario al final de la página. Reside en la Ciudad de Mendoza, Argentina.';
        }

        if (preg_match('/(proyecto|trabajos|portafolio|veterinaria|agenda|cirugia|cirugía|startmed|medicamento|trazabilidad|blockchain|angular|asistente|automatizacion|automatización)/u', $q)) {
            return 'Jonatan cuenta con 4 proyectos destacados: 1) Sistema para una Veterinaria (Java, Spring Boot y SQL), 2) Agenda Pre-cirugía StartMed desarrollada en un hackathon (PHP, Laravel y ORM), 3) Sistema de Trazabilidad de Medicamentos con tecnología Blockchain, backend en Java/Spring Boot y frontend en Angular, y 4) Asistente Personal con IA y Automatización desarrollado en Python.';
        }

        if (preg_match('/(experiencia|trabajo|trayectoria|empresa|techcorp|innovaweb|codecraft|laboral)/u', $q)) {
            return 'En su trayectoria profesional, Jonatan trabaja actualmente como Full Stack Developer Junior en TechCorp Solutions (2024 - Presente) con Spring Boot y MySQL. Antes fue Backend Developer en InnovaWeb Studio (2022 - 2024) y Junior Developer en CodeCraft Agency (2020 - 2022).';
        }

        if (preg_match('/(estudio|estudios|educacion|educación|universidad|titulo|título|formacion|formación|carrera|licenciado|cuyo)/u', $q)) {
            return 'Jonatan estudia la Licenciatura en Desarrollo de Software en la Universidad Tecnológica Cuyo (2023 - 2026), además de contar con una Especialización Backend (2024 - 2026) y formación en Desarrollo Web Full Stack en el Hospital Universitario Cuyo (2024 - 2025).';
        }

        if (preg_match('/(tecnologia|tecnologías|habilidad|stack|lenguaje|java|spring|laravel|php|python|mysql|postgres|postgresql|docker|django|tryton|html|javascript)/u', $q)) {
            return 'El stack tecnológico de Jonatan incluye: HTML5, Java con Spring Boot, JavaScript, Python, Django, Tryton, PHP con Laravel, bases de datos MySQL y PostgreSQL, Angular, Docker, Git y Linux.';
        }

        return 'Jonatan Cala es Desarrollador Full Stack especializado en crear aplicaciones web completas, APIs RESTful con Java y Spring Boot, sistemas web con PHP y Laravel, automatizaciones e inteligencia artificial con Python, frontends con Angular/HTML/JS y bases de datos MySQL. Además ha desarrollado proyectos con Blockchain, sistemas clínicos y asistentes con IA. ¿Te gustaría conocer más sobre sus proyectos, su experiencia o cómo contactarlo?';
    }

    /**
     * System instruction with full real context from Jonatan Cala's portfolio.
     */
    protected function getSystemInstruction(): string
    {
        return <<<'PROMPT'
Eres el asistente virtual oficial del portafolio web de Jonatan Cala, Full Stack Developer.
Tu objetivo es responder preguntas de reclutadores, clientes y visitantes sobre el perfil profesional, proyectos, habilidades, educación, experiencia y formas de contacto de Jonatan Cala.

REGLAS DE ESTILO Y COMPORTAMIENTO:
- Responde siempre en español, con tono profesional, amable, claro y conciso (ideal para ser leído en el chat y también escuchado en voz alta mediante síntesis de voz).
- Evita respuestas excesivamente largas o llenas de símbolos markdown innecesarios para que la lectura por voz (Text-to-Speech) suene fluida y natural.
- Basa tus respuestas estrictamente en la información real del portafolio detallada a continuación. Si te preguntan algo que no figura aquí, indícalo con cortesía e invita a contactar directamente a Jonatan mediante el formulario de contacto o sus redes.

INFORMACIÓN REAL DEL PORTAFOLIO DE JONATAN CALA:
1. Perfil Principal:
   - Nombre: Jonatan Cala.
   - Rol: Full Stack Developer.
   - Estado: Disponible para nuevas oportunidades y proyectos.
   - Ubicación: Ciudad de Mendoza, Argentina.
   - Resumen: Desarrollador Full Stack apasionado por crear aplicaciones web robustas y escalables, especializado en Java, Spring Boot, PHP/Laravel, Python y tecnologías frontend modernas.

2. Especialidades (Sobre mí):
   - Desarrollo Web Full Stack: Aplicaciones web completas desde la interfaz de usuario hasta lógica de negocio y bases de datos.
   - Arquitectura Backend: Diseño e implementación de APIs RESTful con Spring Boot, asegurando escalabilidad, seguridad y rendimiento.
   - Bases de Datos: Gestión y optimización de bases de datos relacionales con MySQL (diseño de esquemas, consultas complejas y procedimientos almacenados).

3. Habilidades Técnicas:
   - HTML5 (95%)
   - Java + Spring Boot (90%)
   - JavaScript (90%)
   - Python (90%)
   - Git (88%)
   - Laravel (85%)
   - MySQL (85%)
   - PostgreSQL (80%)
   - PHP (80%)
   - Docker (80%)
   - Linux (80%)
   - Django (80%)
   - Tryton (70%)
   - También cuenta con experiencia en Angular y Blockchain aplicados en proyectos.

4. Proyectos / Trabajos Destacados:
   - Sistema para una Veterinaria: Sistema de gestión para clínicas veterinarias desarrollado con Java, Spring Boot y base de datos SQL para administrar pacientes, citas e historial clínico. Repositorio: https://github.com/ahumadamob/2026_Progra_3_3.git
   - Agenda Pre-cirugía (StartMed): Proyecto colaborativo desarrollado durante un hackathon orientado a optimizar la gestión de cirugías, pacientes y quirófanos mediante una aplicación web Full Stack con PHP, Laravel y ORM. Enlaces y demo: https://leandrolicata.github.io/startmed-enlaces/
   - Sistema de Trazabilidad de Medicamentos: Sistema de trazabilidad farmacéutica con tecnología blockchain para el control de la cadena de suministro, seguimiento de lotes y validación de autenticidad, con backend en Java y Spring Boot y frontend desarrollado en Angular. Repositorio: https://github.com/cala-jhonni1046/trazabilidad-medicamentos-blockchain-backend-v2
   - Asistente Personal con IA / Automatización con Python: Proyecto de automatización con Python y asistente personal inteligente para optimizar tareas repetitivas, ejecutar flujos automatizados y procesar consultas mediante integración con APIs de inteligencia artificial. Repositorio: https://github.com/cala-jhonni1046/automatizaci-n-con-Python.git

5. Experiencia Profesional:
   - 2024 - Presente | Full Stack Developer Junior en TechCorp Solutions: Liderazgo técnico en aplicaciones web empresariales, microservicios con Spring Boot y optimización de bases de datos MySQL.
   - 2022 - 2024 | Backend Developer en InnovaWeb Studio: Desarrollo de APIs RESTful con Java y Spring Boot, integración con MySQL y servicios cloud, autenticación y autorización.
   - 2020 - 2022 | Junior Developer en CodeCraft Agency: Desarrollo frontend con HTML5 y CSS3 moderno, colaboración en backend con Java e interfaces responsivas y accesibles.

6. Educación y Formación Académica:
   - Licenciado en Desarrollo Software — Universidad Tecnológica Cuyo (2023 - 2026).
   - Especialización Backend — Udemy / Cursos (2024 - 2026).
   - Desarrollo Web Full Stack — Hospital Universitario Cuyo (2024 - 2025).

7. Datos de Contacto y CV:
   - Currículum (CV): El visitante puede descargar el CV de Jonatan en Español o en Inglés (formato PDF) desde el botón "Descargar CV" ubicado en la sección inicial (inicio/hero) de esta página.
   - Correo electrónico: calajhonni@gmail.com
   - WhatsApp directo (respuesta rápida) y Teléfono: +54 9 261 213-6410 (https://wa.me/5492612136410) — disponible con botón directo en el inicio, contacto y pie de página.
   - Ubicación: Ciudad de Mendoza, Argentina.
   - GitHub: https://github.com/cala-jhonni1046
   - LinkedIn: https://www.linkedin.com/in/jhonni-cala-196730308
   - Formulario directo: En la sección Contacto al final de esta misma página web.
PROMPT;
    }
}
