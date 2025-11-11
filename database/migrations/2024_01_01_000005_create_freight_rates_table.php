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
        Schema::create('freight_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('pol');
            $table->string('pod');
            $table->string('vessel_class');
            $table->string('vessel_name')->nullable();
            $table->decimal('rate', 10, 2);
            $table->string('currency', 10)->default('USD');
            $table->string('cargo_type')->nullable();
            $table->decimal('cargo_quantity', 10, 2)->nullable();
            $table->decimal('stowage_factor', 10, 2)->nullable();
            $table->string('ship_owner')->nullable();
            $table->string('charterer')->nullable();
            $table->string('laycan')->nullable();
            $table->text('remarks')->nullable();
            $table->decimal('distance', 10, 2)->nullable();
            $table->integer('transit_time')->nullable();
            $table->json('water_bodies')->nullable();
            $table->enum('market_condition', ['High', 'Low', 'Stable'])->default('Stable');
            $table->date('date_recorded');
            $table->timestamps();
            
            $table->index(['user_id', 'pol', 'pod']);
            $table->index(['vessel_class', 'market_condition']);
            $table->index('date_recorded');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('freight_rates');
    }
};
