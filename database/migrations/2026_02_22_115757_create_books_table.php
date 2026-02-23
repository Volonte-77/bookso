<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained(); // Relie à la catégorie
        $table->string('title');
        $table->string('author');
        $table->text('description');
        $table->decimal('price', 10, 2); // Prix en Franc Congolais
        $table->string('slug')->unique();
        $table->string('cover_image'); // Chemin de la photo de couverture
        $table->string('pdf_path');    // Chemin du fichier PDF
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
