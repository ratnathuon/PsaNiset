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
        Schema::table('listings', function (Blueprint $table) {
            $table->string('previous_status')->nullable()->after('status');
            $table->text('removed_reason')->nullable()->after('previous_status');
            $table->foreignId('removed_by')->nullable()->after('removed_reason')->constrained('users')->nullOnDelete();
            $table->timestamp('removed_at')->nullable()->after('removed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('removed_by');
            $table->dropColumn(['previous_status', 'removed_reason', 'removed_at']);
        });
    }
};
