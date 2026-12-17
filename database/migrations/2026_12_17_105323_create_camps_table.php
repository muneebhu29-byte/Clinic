<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camps', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('doctor_id')->nullable()->constrained()->cascadeOnDelete(); // null = sab doctors
            $table->date('camp_date')->index();
            $table->unsignedInteger('fee'); // 0 = free camp
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camps');
    }
};