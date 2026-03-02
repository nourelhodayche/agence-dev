<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicePacksTable extends Migration
{
    public function up()
    {
        Schema::create('service_packs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade'); // Google Ads, Meta Ads, etc.
            $table->string('pack_type'); // Basic, Pro, Premium
            $table->decimal('price', 10, 2);
            $table->json('features'); // Stockage des caractéristiques en JSON
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_packs');
    }
}
