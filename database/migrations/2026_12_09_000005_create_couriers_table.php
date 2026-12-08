<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('provider', 40)->default('steadfast');
            $table->string('base_url');
            $table->string('api_key')->nullable();
            $table->string('secret_key')->nullable();
            $table->string('phone')->nullable();
            $table->text('note')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->boolean('is_default')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();

            $table->index(['provider', 'is_enabled']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('courier_id')->nullable()->after('status')->constrained('couriers')->nullOnDelete();
        });

        // carry any credentials already saved in site settings into a courier row
        $settings = DB::table('site_settings')->first();

        if ($settings && (! empty($settings->steadfast_api_key) || ! empty($settings->steadfast_secret_key))) {
            $id = DB::table('couriers')->insertGetId([
                'name' => 'SteadFast',
                'provider' => 'steadfast',
                'base_url' => 'https://portal.packzy.com/api/v1',
                'api_key' => $settings->steadfast_api_key,
                'secret_key' => $settings->steadfast_secret_key,
                'is_enabled' => (bool) $settings->steadfast_enabled,
                'is_default' => true,
                'position' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('orders')
                ->whereNotNull('steadfast_consignment_id')
                ->update(['courier_id' => $id]);
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'steadfast_enabled', 'steadfast_api_key', 'steadfast_secret_key',
                'steadfast_base_url',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->boolean('steadfast_enabled')->default(false);
            $table->string('steadfast_api_key')->nullable();
            $table->string('steadfast_secret_key')->nullable();
            $table->string('steadfast_base_url')->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('courier_id');
        });

        Schema::dropIfExists('couriers');
    }
};
