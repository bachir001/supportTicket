<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ticket_assignments')) {
            Schema::table('ticket_assignments', function (Blueprint $table) {
                if (!Schema::hasColumn('ticket_assignments', 'ticket_id')) {
                    $table->foreignId('ticket_id')->nullable()->constrained('tickets');
                }
                if (!Schema::hasColumn('ticket_assignments', 'assigned_by')) {
                    $table->foreignId('assigned_by')->nullable()->constrained('users');
                }
                if (!Schema::hasColumn('ticket_assignments', 'assigned_to')) {
                    $table->foreignId('assigned_to')->nullable()->constrained('users');
                }
                if (!Schema::hasColumn('ticket_assignments', 'note')) {
                    $table->text('note')->nullable();
                }
                if (!Schema::hasColumn('ticket_assignments', 'created_at')) {
                    $table->timestamp('created_at')->useCurrent();
                }
            });
        }
    }

    public function down(): void
    {
        // No destructive rollback to avoid data loss.
    }
};
