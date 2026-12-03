<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0419_diary', function (Blueprint $table) {
            $table->id();
            $table->string('witness_name');
            $table->boolean('public_flag')->default(false);
            $table->string('next_step');
            $table->text('diary_note')->nullable();
            $table->date('follow_up_on')->nullable();
            $table->string('severity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0419_diary');
    }
};
