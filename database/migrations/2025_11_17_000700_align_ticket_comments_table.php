<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ticket_comments')) {
            Schema::table('ticket_comments', function (Blueprint $table) {
                if (!Schema::hasColumn('ticket_comments', 'internal')) {
                    $table->boolean('internal')->default(false)->after('body');
                }
                if (!Schema::hasColumn('ticket_comments', 'created_at')) {
                    $table->timestamp('created_at')->useCurrent();
                }
            });
        }
    }

    public function down(): void
    {
        // Non-destructive: no rollback to avoid data loss.
    }
};
