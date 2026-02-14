<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('age');
            $table->string('gender');
            $table->string('experience')->nullable();
            $table->string('availability');
            $table->date('join_date');
            $table->string('image')->nullable(); // store uploads/volunteers/...
            $table->string('mobile');
            $table->string('email')->unique();
            $table->text('skills');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
