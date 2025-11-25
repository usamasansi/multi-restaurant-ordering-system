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
        Schema::create('tables', function (Blueprint $table) {
            $table->id(); // Primary key (auto-increment)

            $table->string('name'); // Table name

            $table->enum('status', ['active', 'inactive'])->default('active'); // Restricts to only two statuses

            $table->foreignId('restaurant_id') // Foreign key to the users table
                ->constrained('users', 'id')
                ->onDelete('cascade'); // If restaurant deleted, tables will be deleted too

            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};
