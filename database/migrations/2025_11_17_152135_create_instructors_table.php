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
        Schema::create('instructors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('bio')->nullable();
            $table->text('experience_years')->nullable();
            $table->json('specializations')->nullable(); // Array of specializations
            $table->string('certification')->nullable();
            $table->string('profile_image')->nullable();
            $table->json('available_days')->nullable(); // Array of available days
            $table->time('available_start_time')->nullable();
            $table->time('available_end_time')->nullable();
            $table->decimal('hourly_rate', 8, 2)->nullable();
            $table->boolean('is_available')->default(true);
            $table->text('achievements')->nullable();
            $table->text('contact_info')->nullable();
            $table->timestamps();
            
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructors');
    }
};