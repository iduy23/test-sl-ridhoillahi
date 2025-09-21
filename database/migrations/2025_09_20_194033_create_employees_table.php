<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('employees', function (Blueprint $table) {
    $table->id();
    $table->string('employee_code')->unique();
    $table->string('name');
    $table->enum('gender', ['M','F'])->nullable();
    $table->date('date_of_birth')->nullable();
    $table->string('email')->unique();
    $table->string('phone')->nullable();
    $table->foreignId('department_id')->constrained('departments')->cascadeOnUpdate()->restrictOnDelete();
    $table->foreignId('position_id')->constrained('positions')->cascadeOnUpdate()->restrictOnDelete();
    $table->date('hire_date')->nullable();
    $table->string('status')->default('active'); // active/inactive
    $table->text('address')->nullable();
    $table->timestamps();
    $table->softDeletes();
    });
    }
    public function down(): void
    {
    Schema::dropIfExists('employees');
    }
};
