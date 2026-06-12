<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_modes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم النمط: حضوري، تمهين، معابر، تأهيلي
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_modes');
    }
};