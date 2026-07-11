<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    // التحقق أولاً: إذا كان الحقل غير موجود قم بإضافته
    if (!Schema::hasColumn('custodies', 'notes')) {
        Schema::table('custodies', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('amount');
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custodies', function (Blueprint $table) {
            //
        });
    }
};
