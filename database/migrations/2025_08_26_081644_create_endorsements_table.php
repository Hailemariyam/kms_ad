<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('endorsements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('skill_name'); // Changed from skill_id to skill_name
            $table->string('endorsed_by'); // Keep as string for endorser name
            $table->date('endorsement_date')->nullable();
            $table->text('endorsement_message')->nullable(); // Optional message field
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('endorsements');
    }
};
