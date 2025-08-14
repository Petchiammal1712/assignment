<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('urls', function (Blueprint $table) {
            $table->id();
            $table->text('original_url');
            $table->string('short_code', 16)->unique();
            $table->unsignedBigInteger('clicks')->default(0);
            $table->timestamp('last_accessed_at')->nullable();
            $table->timestamps();
            $table->index('short_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('urls');
    }
};
