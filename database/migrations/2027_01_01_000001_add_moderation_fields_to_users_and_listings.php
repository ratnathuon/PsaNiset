<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('student');
            $table->timestamp('suspended_at')->nullable();
        });

        Schema::table('listings', function (Blueprint $table): void {
            $table->string('previous_status')->nullable();
            $table->text('removed_reason')->nullable();
            $table->foreignId('removed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('removed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('removed_by');
            $table->dropColumn(['previous_status', 'removed_reason', 'removed_at']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['role', 'suspended_at']);
        });
    }
};
