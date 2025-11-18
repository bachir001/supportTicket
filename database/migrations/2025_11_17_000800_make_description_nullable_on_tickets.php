<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tickets') && Schema::hasColumn('tickets', 'description')) {
            // If body exists but is null while description has data, copy it over once
            if (Schema::hasColumn('tickets', 'body')) {
                DB::statement('UPDATE tickets SET body = description WHERE body IS NULL AND description IS NOT NULL');
            }

            // Allow description to be nullable so inserts that ignore it don't fail
            DB::statement('ALTER TABLE tickets MODIFY description TEXT NULL');
        }
    }

    public function down(): void
    {
        // Intentionally left empty to avoid re-enforcing NOT NULL on description
    }
};
