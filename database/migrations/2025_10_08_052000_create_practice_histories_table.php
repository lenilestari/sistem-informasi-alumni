<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('transcript')->nullable();
            $table->text('english_text')->nullable();
            $table->text('indo_text')->nullable();
            $table->text('grammar')->nullable();
            $table->text('vocabulary')->nullable();
            $table->text('examples')->nullable(); // JSON string
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_histories');
    }
};

