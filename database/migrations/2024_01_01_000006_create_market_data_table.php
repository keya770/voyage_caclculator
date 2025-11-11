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
        Schema::create('market_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->string('segment');
            $table->string('vessel_size');
            $table->string('route');
            $table->decimal('rate', 10, 2);
            $table->decimal('change_percent', 5, 2);
            $table->enum('condition', ['High', 'Low', 'Stable'])->default('Stable');
            $table->timestamps();
            
            $table->index(['user_id', 'date']);
            $table->index(['segment', 'condition']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('market_data');
    }
};
