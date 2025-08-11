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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_type_id')->constrained()->cascadeOnDelete(); // 報表類型
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // 上傳者
            $table->foreignId('department_id')->constrained()->cascadeOnDelete(); // 上傳部門
            $table->string('title'); // 報表標題
            $table->text('description')->nullable(); // 報表描述
            $table->string('file_path'); // 檔案路徑
            $table->string('original_filename'); // 原始檔名
            $table->string('file_size'); // 檔案大小
            $table->string('mime_type'); // 檔案類型
            $table->date('report_date'); // 報表日期
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); // 審核狀態
            $table->text('review_notes')->nullable(); // 審核備註
            $table->foreignId('reviewed_by')->nullable()->constrained('users'); // 審核者
            $table->timestamp('reviewed_at')->nullable(); // 審核時間
            $table->timestamps();
            
            $table->index(['report_type_id', 'department_id', 'report_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
