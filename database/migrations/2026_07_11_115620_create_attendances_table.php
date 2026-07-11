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
    Schema::dropIfExists('attendances');

    Schema::create('attendances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade'); 
        $table->date('date'); 
        $table->time('signin_time')->nullable(); // تم التعديل ليطابق موديلك
        $table->time('signout_time')->nullable(); // تم التعديل ليطابق موديلك
        $table->string('status')->default('حاضر'); 
        $table->integer('late_minutes')->default(0);
        $table->integer('overtime_minutes')->default(0);
        $table->integer('early_out_minutes')->default(0);
        $table->text('note')->nullable();
        $table->decimal('lat', 10, 8)->nullable();
        $table->decimal('lng', 11, 8)->nullable();
        $table->decimal('distance_from_branch', 10, 2)->nullable();
        $table->timestamps();

        $table->unique(['employee_id', 'date']);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
