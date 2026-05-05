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
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('employee_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('rfc')->nullable();
            $table->string('curp')->nullable();
            $table->string('job_title')->nullable();
            $table->string('department')->nullable();
            $table->string('pay_cycle');
            $table->decimal('daily_salary', 12, 2)->default(0);
            $table->date('start_date');
            $table->string('status')->default('active');
            $table->string('bank_account')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
