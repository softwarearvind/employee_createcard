<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiVoiceController extends Controller
{
    public function index()
    {
        return view('voice-call');
    }

    public function chat(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:5000',
    ]);

    try {

        $apiKey = env('GROQ_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'error' => 'GROQ_API_KEY is missing from .env'
            ], 500);
        }

        $response = Http::withToken($apiKey)
            ->timeout(60)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'llama-3.1-8b-instant',

                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a helpful AI voice assistant. Give short and simple answers.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $request->message
                    ],
                ],

                'temperature' => 0.5,
                'max_completion_tokens' => 300,
            ]);

        if ($response->failed()) {

            return response()->json([
                'success' => false,
                'status' => $response->status(),
                'error' => $response->json(),
                'raw' => $response->body(),
            ], 500);
        }

        $answer = $response->json('choices.0.message.content');

        return response()->json([
            'success' => true,
            'answer' => $answer,
        ]);

    } catch (\Throwable $e) {

        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ], 500);
    }
}
}
