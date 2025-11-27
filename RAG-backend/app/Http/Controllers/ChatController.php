<?php


namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GroqService;
use App\Models\Message;


class ChatController extends Controller{

    protected $groq;

    public function __construct(GroqService $groq){
        $this->groq = $groq;
    }

    public function chat(Request $request){

        $request->validate([
            'message' => 'required|string',
            'history' => 'nullable|array',
        ]);

        $userMessage = $request->input('message');
        $history = $request->input('history', []);

        // Persist user message
        Message::create(['role' => 'user', 'content' => $userMessage]);

        // Build messages for Groq API: include any history (system + previous assistant/user pairs)
        $messages = [];
        foreach ($history as $m) {
            $messages[] = [
                'role' => $m['role'],
                'content' => $m['content'] ?? '',
            ];
        }

        // Append current user message
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        // Call Groq
        $res = $this->groq->chat($messages);

        // Groq returns choices[] -> message
        $assistantText = null;
        if (isset($res['choices'][0]['message']['content'])) {
            $assistantText = $res['choices'][0]['message']['content'];
        } elseif (isset($res['choices'][0]['text'])) {
            // fallback
            $assistantText = $res['choices'][0]['text'];
        }

        // Persist assistant response
        if ($assistantText) {
            Message::create(['role' => 'assistant', 'content' => $assistantText]);
        }

        return response()->json([
            'assistant' => $assistantText,
            'raw' => $res,
        ]);
    }
}