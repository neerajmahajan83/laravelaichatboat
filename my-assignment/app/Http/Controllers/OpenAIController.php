<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class OpenAIController extends Controller
{
    public function index()
    {
        return view('ai-chat', ['response' => null]);
    }

    public function generate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string|max:2000',
        ]);

        $apiKey = env('COHERE_API_KEY');

        // Setup the data array for the API request
        $data = [
            'model' => 'command-a-03-2025',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $request->input('prompt')
                ]
            ]
        ];

        // Initialize Native PHP cURL
       $ch = curl_init('https://api.cohere.com/v2/chat');

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $apiKey,
            ],
            // BYPASS LOCAL WAMP SSL CERTIFICATE ISSUES SAFELY FOR DEVELOPMENT:
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        // Execute the call
        $responseRaw = curl_exec($ch);
        
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception('Cohere Transport cURL Error: ' . $error);
        }
        curl_close($ch);

        $result = json_decode($responseRaw, true);

        // Check for specific Cohere system error indicators
        if (isset($result['message']) && !isset($result['id'])) {
            throw new Exception('Cohere Server Message: ' . $result['message']);
        }

        // Strict mapping path for Cohere V2 JSON layout array output
        $response =   $result['message']['content'][0]['text'] ?? 'Error: Cohere response format parsing mismatch.';


 

        return view('ai-chat', compact('response'));
    }
}