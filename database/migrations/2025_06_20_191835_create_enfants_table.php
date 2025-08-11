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
        Schema::create('enfants', function (Blueprint $table) {
    $table->id();
    $table->string('nom');
    $table->string('prenom');
    $table->integer('age');
    $table->string('phone', 15);
    $table->enum('sexe', ['M','F']);
    $table->string('classe');
    $table->foreignId('categorie_id')->constrained()->onDelete('cascade');
    $table->timestamps();
    
    // DB::statement("ALTER TABLE enfants MODIFY sexe ENUM('G', 'F') NOT NULL");
});

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enfants');
    }
};
