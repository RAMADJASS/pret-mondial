<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConversationsTable extends Migration
{
    public function up()
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // nullable si guests
            $table->string('session_id')->nullable(); // utile pour invités
            $table->enum('source', ['bot','user','agent','system'])->default('user');
            $table->text('message')->nullable();
            $table->text('response')->nullable();
            $table->string('status')->default('open'); // open, closed, pending
            $table->json('meta')->nullable(); // pour stocker pièces jointes, intent, etc.
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('conversations');
    }
}
