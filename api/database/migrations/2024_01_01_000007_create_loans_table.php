<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('book_id', 20);
            $table->foreignId('user_id')->constrained('users');
            $table->timestamp('issued_at')->useCurrent();
            $table->timestamp('due_at');
            $table->timestamp('returned_at')->nullable();
            $table->tinyInteger('return_status')->default(0);
            $table->decimal('fine', 10, 2)->default(0);
            $table->tinyInteger('renewal_count')->default(0);
            $table->timestamps();

            $table->foreign('book_id')->references('id')->on('books');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
