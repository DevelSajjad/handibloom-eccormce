<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('tracking_number')->nullable()->after('status');
            $table->text('admin_note')->nullable()->after('tracking_number');
            $table->timestamp('status_changed_at')->nullable()->after('admin_note');
            $table->index('status');
            $table->index('placed_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['placed_at']);
            $table->dropColumn(['tracking_number', 'admin_note', 'status_changed_at']);
        });
    }
};
