<?php

// database/migrations/xxxx_xx_xx_create_echanges_table.php

// database/migrations/xxxx_xx_xx_create_echanges_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('echanges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_user_id');
            $table->unsignedBigInteger('to_user_id')->nullable();
            $table->text('contenu')->nullable(); // message texte
            $table->string('media')->nullable(); // image, vidéo, document
            $table->string('audio')->nullable(); // audio
            $table->string('statut')->default('envoye'); // envoye, vu, etc.
            $table->timestamps();

            $table->foreign('from_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('to_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('echanges');
    }
};
