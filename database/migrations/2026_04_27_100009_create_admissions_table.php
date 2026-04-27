<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('registration_no')->unique();
            $table->string('full_name');
            $table->string('gender', 1);
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('previous_school');
            $table->string('parent_name');
            $table->string('parent_phone');
            $table->string('program_choice');
            $table->text('notes')->nullable();
            $table->string('status')->default('MENUNGGU');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
