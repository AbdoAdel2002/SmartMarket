<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('webhook_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('webhook_logs', 'event_id')) {
                $table->string('event_id')->nullable()->after('id');
            }
            if (! Schema::hasIndex('webhook_logs', 'webhook_logs_event_id_provider_index')) {
                $table->index(['event_id', 'provider'], 'webhook_logs_event_id_provider_index');
            }
        });
    }

    public function down(): void
    {
        Schema::table('webhook_logs', function (Blueprint $table) {
            $table->dropIndex('webhook_logs_event_id_provider_index');
            $table->dropColumn('event_id');
        });
    }
};