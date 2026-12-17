<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained();
            $table->foreignId('doctor_id')->constrained();
            $table->date('visit_date')->index();
            $table->unsignedInteger('token_no');
            $table->unsignedInteger('fee');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('net');
            $table->unsignedInteger('doctor_share');
            $table->unsignedInteger('hospital_share');
            $table->string('status', 15)->default('waiting');
            $table->string('cancel_reason')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('cancelled_by')->nullable()->constrained('users');
            $table->timestamp('called_at')->nullable();
            $table->timestamps();
            $table->unique(['doctor_id', 'visit_date', 'token_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};