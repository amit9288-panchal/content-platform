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
        Schema::create('indexed_articles', function (Blueprint $table) {
            $table->id();
            $table->uuid('article_id')->nullable();
            $table->string('title');
            $table->text('body');
            $table->string('status')->nullable();
            $table->string('last_event')->nullable();
            $table->timestamp('last_event_at')->nullable();
            $table->timestamps();

            $table->unique('article_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indexed_articles');
    }
};
