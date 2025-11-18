<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ticket_comments') && !Schema::hasColumn('ticket_comments', 'parent_id')) {
            Schema::table('ticket_comments', function (Blueprint $table) {
                $table->foreignId('parent_id')->nullable()->after('user_id')->constrained('ticket_comments');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ticket_comments') && Schema::hasColumn('ticket_comments', 'parent_id')) {
            Schema::table('ticket_comments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('parent_id');
            });
        }
    }
};
