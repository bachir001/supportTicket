<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tickets')) {
            if (!Schema::hasColumn('tickets', 'body')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->text('body')->after('title');
                });
            }

            if (!Schema::hasColumn('tickets', 'status')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->enum('status', ['new','assigned','in_progress','awaiting_client','resolved','closed'])->default('new')->after('body');
                });
            }

            if (!Schema::hasColumn('tickets', 'client_id')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->foreignId('client_id')->nullable()->constrained('users')->after('status');
                });
            }

            if (!Schema::hasColumn('tickets', 'current_assignee_id')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->foreignId('current_assignee_id')->nullable()->constrained('users')->after('client_id');
                });
            }

            if (!Schema::hasColumn('tickets', 'created_at')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->timestamp('created_at')->nullable();
                });
            }

            if (!Schema::hasColumn('tickets', 'updated_at')) {
                Schema::table('tickets', function (Blueprint $table) {
                    $table->timestamp('updated_at')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        // Intentionally left blank to avoid accidental data loss when rolling back.
    }
};
