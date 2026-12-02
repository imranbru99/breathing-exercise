<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breath_rounds', function (Blueprint $table) {
            $table->id();
            $table->string('pattern');
            $table->unsignedInteger('minutes')->default(0);
            $table->string('after');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breath_rounds');
    }
};
