<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('steadfast_enabled')->default(false)->after('meta_description');
            $table->string('steadfast_api_key')->nullable()->after('steadfast_enabled');
            $table->string('steadfast_secret_key')->nullable()->after('steadfast_api_key');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('steadfast_consignment_id')->nullable()->after('admin_note');
            $table->string('steadfast_tracking_code')->nullable()->after('steadfast_consignment_id');
            $table->string('steadfast_status')->nullable()->after('steadfast_tracking_code');
            $table->timestamp('steadfast_sent_at')->nullable()->after('steadfast_status');
            $table->index('steadfast_consignment_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['steadfast_consignment_id']);
            $table->dropColumn(['steadfast_consignment_id', 'steadfast_tracking_code', 'steadfast_status', 'steadfast_sent_at']);
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['steadfast_enabled', 'steadfast_api_key', 'steadfast_secret_key']);
        });
    }
};
