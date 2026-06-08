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
        Schema::create('component_ticket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('components_id')->constrained('components')->cascadeOnDelete();
            $table->foreignUuid('tickets_id')->constrained('tickets')->cascadeOnDelete();


            $table->integer('quantity')->default(1);
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('component_ticket');
    }
};
