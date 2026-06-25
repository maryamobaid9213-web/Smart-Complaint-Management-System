<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Normalize legacy values and restrict priority to low, medium, high.
     */
    public function up(): void
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        if (! Schema::hasColumn('complaints', 'priority')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            });

            return;
        }

        DB::table('complaints')->whereIn('priority', ['critical', 'urgent'])->update(['priority' => 'high']);
        DB::table('complaints')->where(function ($q) {
            $q->whereNotIn('priority', ['low', 'medium', 'high'])
                ->orWhereNull('priority');
        })->update(['priority' => 'medium']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('complaints', 'priority')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN priority ENUM('low', 'medium', 'high', 'critical') NOT NULL DEFAULT 'medium'");
        }
    }
};
