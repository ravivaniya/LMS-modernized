<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('member_id', 20)->unique()->nullable();
            $table->string('name', 200);
            $table->string('email', 200)->unique()->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('address', 300)->nullable();
            $table->string('department', 100)->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'librarian', 'member'])->default('member');
            $table->boolean('must_change_password')->default(false);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
