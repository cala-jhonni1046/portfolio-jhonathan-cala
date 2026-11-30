<?php

namespace App\Http\Controllers;

use App\Services\GeminiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ChatbotController extends Controller
{
    public function __construct(public GeminiChatService $geminiChatService) {}

    public function message(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['sometimes', 'array', 'max:12'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,model'],
            'history.*.text' => ['required_with:history', 'string', 'max:1500'],
        ]);

        try {
            $reply = $this->geminiChatService->ask(
                $validated['message'],
                $validated['history'] ?? []
            );

            return response()->json([
                'reply' => $reply,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'error' => 'En este momento el asistente no está disponible. Por favor, intenta de nuevo en unos segundos o utiliza el formulario de contacto.',
            ], 503);
        }
    }
}
