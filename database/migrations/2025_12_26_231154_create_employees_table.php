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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->string('title')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('country')->nullable();
            $table->boolean('deleted')->default(false);
            $table->date('dob')->nullable();
            $table->string('nationality')->nullable();
            $table->string('designation')->nullable();
            $table->string('national_insurance_number')->nullable();
            $table->string('mobile')->nullable();
            $table->string('day_time_phone')->nullable();
            $table->string('home_telephone')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('first_address')->nullable();
            $table->string('second_address')->nullable();
            $table->string('third_address')->nullable();
            $table->string('town')->nullable();
            $table->string('postcode')->nullable();
            $table->string('password')->nullable();
            $table->string('profile')->nullable();
            $table->enum('salary_type',['monthly','hourly'])->default('monthly');
            $table->decimal('salary',10,2)->default(0);
            $table->date('date_of_join')->nullable();
            $table->longText('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
