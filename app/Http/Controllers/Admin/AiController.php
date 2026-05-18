<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function suggest(Request $request)
    {
        $request->validate([
            'content'     => 'required|string|max:8000',
            'instruction' => 'required|string|max:500',
        ]);

        $apiKey = config('services.anthropic.key');

        if (!$apiKey) {
            return response()->json(['error' => 'API key de Anthropic no configurada. Agrega ANTHROPIC_API_KEY en tu .env'], 500);
        }

        $systemPrompt = <<<PROMPT
Eres un editor de periodismo ciudadano para YoCiudadano, un medio digital de Ciudad Juárez, Chihuahua, México.
Tu estilo es claro, directo y en español neutro mexicano. Escribes para lectores de Ciudad Juárez.
Cuando el usuario pida cambios, responde ÚNICAMENTE con el texto corregido, sin explicaciones, comentarios ni marcadores markdown adicionales.
Si el texto tiene etiquetas HTML, mantenlas en tu respuesta.
PROMPT;

        $userMessage = "Instrucción: {$request->instruction}\n\nTexto a editar:\n{$request->content}";

        $response = Http::withHeaders([
            'x-api-key'         => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type'      => 'application/json',
        ])->timeout(30)->post('https://api.anthropic.com/v1/messages', [
            'model'      => config('services.anthropic.model'),
            'max_tokens' => 2048,
            'system'     => $systemPrompt,
            'messages'   => [
                ['role' => 'user', 'content' => $userMessage],
            ],
        ]);

        if (!$response->successful()) {
            return response()->json([
                'error' => 'Error al contactar la API de Anthropic: ' . $response->status(),
            ], 500);
        }

        $suggestion = $response->json('content.0.text', '');

        return response()->json(['suggestion' => trim($suggestion)]);
    }

    public function uploadImage(Request $request)
    {
        $request->validate(['image' => 'required|image|max:4096']);

        $path = $request->file('image')->store('articles/editor', 'public');

        return response()->json([
            'success' => 1,
            'file'    => ['url' => asset('storage/' . $path)],
        ]);
    }
}
