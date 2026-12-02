<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('patients', function (Blueprint $table) {
        $table->id();
        $table->string('nik', 16)->unique();
        $table->string('name');
        $table->text('address');
        $table->date('date_of_birth');
        $table->enum('gender', ['L', 'P']);
        $table->string('phone_number');
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
