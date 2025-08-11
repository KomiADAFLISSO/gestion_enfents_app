<?php

// database/migrations/2025_06_24_000000_create_messageries_and_messages_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Table messageries (conversations)
        Schema::create('messageries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id_1');
            $table->unsignedBigInteger('user_id_2');
            $table->timestamps();

            $table->unique(['user_id_1', 'user_id_2']);

            $table->foreign('user_id_1')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('user_id_2')->references('id')->on('users')->onDelete('cascade');
        });

        // Table messages
        
    }

    public function down()
    {
      
        Schema::dropIfExists('messageries');
    }
};
