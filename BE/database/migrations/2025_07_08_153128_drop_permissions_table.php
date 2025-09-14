<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Xoá bảng nếu tồn tại
        Schema::dropIfExists('permissions');
    }

    public function down(): void
    {
        // (Tuỳ chọn) Tạo lại bảng nếu rollback
    }
};
