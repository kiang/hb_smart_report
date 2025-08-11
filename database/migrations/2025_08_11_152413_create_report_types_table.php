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
        Schema::create('report_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // 報表名稱
            $table->text('description')->nullable(); // 報表描述
            $table->enum('frequency', [
                'yearly', 'half_yearly', 'seasonal', 'bi_monthly', 
                'monthly', 'weekly', 'irregular'
            ]); // 收集頻率
            $table->json('target_departments')->nullable(); // 目標部門 (JSON array of department IDs)
            $table->date('start_date')->nullable(); // 開始收集日期
            $table->date('end_date')->nullable(); // 結束收集日期
            $table->boolean('is_active')->default(true); // 是否啟用
            $table->text('instructions')->nullable(); // 填報說明
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_types');
    }
};
