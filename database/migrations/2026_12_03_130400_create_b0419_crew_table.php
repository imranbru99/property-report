<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0419_crew', function (Blueprint $table) {
            $table->id();
            $table->string('phone_no');
            $table->string('station_name');
            $table->string('skill_name');
            $table->date('review_on')->nullable();
            $table->string('emergency_name');
            $table->string('language_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0419_crew');
    }
};
