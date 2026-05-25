<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth; 
use App\Models\AiChat;

class AiChatController extends Controller
{
    /**
     * Menampilkan halaman utama chat AI beserta riwayatnya.
     */
    public function index()
    {
        // Ambil maksimal 20 riwayat chat terakhir milik user yang sedang login
        $chats = AiChat::where('user_id', Auth::id())
                        ->orderBy('created_at', 'asc')
                        ->get();

        return view('ai-chat.index', compact('chats'));
    }

    /**
     * Memproses pesan dari user, mengambil respons dari Gemini Free, dan menyimpannya.
     */
    public function sendMessage(Request $request)
    {
        // 1. Validasi input dari form chat
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $userMessage = $request->input('message');
        
        // Mengambil key lewat config/services.php agar aman dari cache .env
        $apiKey = config('services.gemini.api_key');

        if (!$apiKey) {
            return response()->json(['ai_response' => 'Sistem Error: API Key belum dikonfigurasi di file .env.'], 500);
        }

        try {
            // 2. Definisikan instruksi karakter AI SiPPPA
            $systemInstruction = "Kamu adalah Asisten Virtual resmi dari aplikasi SiPPPA (Sistem Informasi Pemberdayaan Perempuan dan Perlindungan Anak). "
                . "Tugasmu membantu memberikan informasi aduan, hak anak, dan pencegahan kekerasan dengan penuh empati, sopan, dan bijaksana. "
                . "Jika ada user yang curhat atau mengadu bahwa mereka mengalami kekerasan, tanggapi dengan sangat ramah, tenangkan emosi mereka, "
                . "lalu arahkan mereka dengan jelas untuk menggunakan menu 'Laporkan' pada aplikasi demi keamanan dan privasi data mereka. Jawab menggunakan Bahasa Indonesia.";

// 3. Request ke API Gemini menggunakan model terbaru Gemini 2.5 Flash
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            [
                                'text' => "System Instruction (Patuhi aturan ini): " . $systemInstruction . "\n\nPertanyaan User: " . $userMessage
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 800,
                ]
            ]);

            // 4. Jika API sukses merespon (Status 200)
            if ($response->successful()) {
                $result = $response->json();
                $aiResponse = $result['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if ($aiResponse) {
                    
                    // ================= SIMPAN KE DATABASE =================
                    AiChat::create([
                        'user_id' => Auth::id(),
                        'user_message' => $userMessage,
                        'ai_response' => $aiResponse,
                    ]);
                    // ======================================================

                    return response()->json([
                        'user_message' => $userMessage,
                        'ai_response' => $aiResponse
                    ]);
                }
            }

            // Catat log jika terjadi kegagalan respon dari Google
            Log::error('Gemini Free API Error Response: ' . $response->body());
            
            $errorData = $response->json();
            $errorMessage = $errorData['error']['message'] ?? 'Status Error ' . $response->status();
            
            return response()->json([
                'ai_response' => 'Google API Error (' . $response->status() . '): ' . $errorMessage
            ], 502);

        } catch (\Exception $e) {
            Log::error('AiChatController Free Exception: ' . $e->getMessage());
            return response()->json([
                'ai_response' => 'Gagal terhubung ke server AI: ' . $e->getMessage()
            ], 500);
        }
    }
}