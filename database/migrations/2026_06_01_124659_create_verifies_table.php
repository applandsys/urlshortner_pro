<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the 'verifies' table to store verification metadata and content.
     */
    public function up(): void
    {
        Schema::create('verifies', function (Blueprint $table) {
            $table->id(); // Primary auto-incrementing ID

            // Indicates the origin of the verification request (e.g., social media platform)
            $table->string('source')->default('facebook-business');

            // The name or identifier associated with the verification entry
            $table->string('name');

            // Detailed content or verification tokens/data
            $table->text('content');

            // Tracks the lifecycle of the verification record
            $table->enum('status', ['verified', 'pending'])->default('verified');

            $table->timestamps(); // Standard created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     * Drops the 'verifies' table.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifies');
    }
};
