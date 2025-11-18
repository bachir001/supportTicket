<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ticket_photos')) {
            Schema::table('ticket_photos', function (Blueprint $table) {
                if (!Schema::hasColumn('ticket_photos', 'uploaded_by')) {
                    $table->foreignId('uploaded_by')->nullable()->constrained('users');
                }
                if (!Schema::hasColumn('ticket_photos', 'created_at')) {
                    $table->timestamp('created_at')->useCurrent();
                }
            });
        }
    }

    public function down(): void
    {
        // Non-destructive rollback to avoid data loss.
    }
};
