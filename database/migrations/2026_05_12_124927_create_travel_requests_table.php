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
        Schema::create('travel_requests', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->text('purpose');
    $table->date('departure_date');
    $table->date('return_date');
    $table->foreignId('origin_city_id')->constrained('cities');
    $table->foreignId('destination_city_id')->constrained('cities');
    $table->integer('duration');
    $table->decimal('distance_km', 10, 2)->nullable();
    $table->decimal('daily_allowance', 15, 2)->nullable();
    $table->decimal('total_allowance', 15, 2)->nullable();
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->foreignId('approved_by')->nullable()->constrained('users');
    $table->timestamp('approved_at')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travel_requests');
    }
};
