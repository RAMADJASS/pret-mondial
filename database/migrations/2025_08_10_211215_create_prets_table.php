<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('prets', function (Blueprint $table) {
            $table->id();
            $table->decimal('montant', 15, 2);
            $table->string('devise', 10);
            $table->integer('dureeMois');
            $table->string('type');
            $table->string('civilite');
            $table->string('nomComplet');
            $table->string('adresse');
            $table->string('ville');
            $table->string('codePostal');
            $table->string('pays');
            $table->string('telephoneMobile');
            $table->string('whatsapp');
            $table->string('emailIdentite');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('prets');
    }

};
