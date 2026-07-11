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
        Schema::create('attendance_raw_logs', function ($table) {
            $table->id();
    $table->string('employee_code'); // رقم البصمة (مثل 4)
    $table->string('employee_name')->nullable();
    $table->dateTime('punch_time'); // التاريخ والوقت معاً
    $table->string('device_name')->nullable(); // اسم الباب أو الماكينة
    $table->timestamps();
    
    // منع تكرار نفس البصمة لنفس الموظف في نفس الثانية
    $table->unique(['employee_code', 'punch_time']); 
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_raw_logs');
    }
};
