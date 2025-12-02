<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('person_name');
            $table->string('email')->unique();
            $table->string('animal_name', 255);
            $table->enum('animal_type', ['dog','cat','bird','rabbit','hamster','guinea_pig','ferret','snake','lizard','turtle','fish','horse','cow','sheep','goat','other']);
            $table->integer('animal_age');
            $table->text('symptoms');
            $table->date('date');
            $table->enum('period', ['morning', 'afternoon']);
            $table->foreignId('vet_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
