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
        Schema::create('e_modul_embeds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('e_modul_id')->constrained('e_moduls')->cascadeOnDelete();
            $table->unsignedInteger('page_number');
            $table->string('title')->nullable();
            $table->text('embed_code');
            $table->decimal('pos_x', 6, 2)->default(10.00);
            $table->decimal('pos_y', 6, 2)->default(10.00);
            $table->decimal('width', 6, 2)->default(80.00);
            $table->decimal('height', 6, 2)->default(35.00);
            $table->timestamps();

            $table->index(['e_modul_id', 'page_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('e_modul_embeds');
    }
};
