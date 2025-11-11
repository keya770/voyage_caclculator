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
        Schema::create('vessel_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('category', ['Dry Bulk', 'Tankers', 'Containers', 'General Cargo', 'Offshore']);
            $table->string('size_range');
            $table->text('description')->nullable();
            $table->decimal('default_speed_kn', 5, 2)->default(12.00);
            $table->integer('dwt')->nullable();
            $table->integer('teu')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_classes');
    }
};
