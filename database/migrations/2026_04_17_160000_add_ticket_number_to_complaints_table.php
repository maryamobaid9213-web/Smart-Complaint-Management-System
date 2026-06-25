<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        if (! Schema::hasColumn('complaints', 'ticket_number')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->string('ticket_number', 32)->nullable()->after('student_id');
            });
        }

        $max = 0;
        foreach (DB::table('complaints')->whereNotNull('ticket_number')->pluck('ticket_number') as $t) {
            if (preg_match('/^CMP-(\d+)$/', (string) $t, $m)) {
                $max = max($max, (int) $m[1]);
            }
        }

        $seq = $max;
        $rows = DB::table('complaints')->whereNull('ticket_number')->orderBy('complaint_id')->get();
        foreach ($rows as $row) {
            $seq++;
            DB::table('complaints')->where('complaint_id', $row->complaint_id)->update([
                'ticket_number' => 'CMP-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
            ]);
        }

        Schema::table('complaints', function (Blueprint $table) {
            $table->unique('ticket_number');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('complaints') || ! Schema::hasColumn('complaints', 'ticket_number')) {
            return;
        }

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropUnique(['ticket_number']);
            $table->dropColumn('ticket_number');
        });
    }
};
