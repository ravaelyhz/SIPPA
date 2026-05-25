<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('ai_chats', function (Blueprint $table) {
        $table->id();
        // Menghubungkan chat ke user yang sedang login
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        
        // Menyimpan teks pertanyaan user dan jawaban dari AI
        $table->text('user_message');
        $table->text('ai_response');
        
        $table->timestamps(); // Ini otomatis mencatat waktu chat (created_at)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_chats');
    }
};
