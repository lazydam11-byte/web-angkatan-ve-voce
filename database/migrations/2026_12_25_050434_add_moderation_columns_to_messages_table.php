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
        Schema::table('messages', function (Blueprint $table) {
            $table->unsignedInteger('report_count')->default(0)->after('content');
            $table->timestamp('hidden_at')->nullable()->after('report_count')->index();
            $table->timestamp('reviewed_at')->nullable()->after('hidden_at');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['hidden_at']);
            $table->dropColumn(['report_count', 'hidden_at', 'reviewed_at']);
        });
    }
};
