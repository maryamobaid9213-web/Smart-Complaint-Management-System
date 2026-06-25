<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResolutionToComplaintsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        Schema::table('complaints', function (Blueprint $table) {
            if (! Schema::hasColumn('complaints', 'resolution')) {
                $table->text('resolution')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'actions_taken')) {
                $table->text('actions_taken')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'notify_student')) {
                $table->boolean('notify_student')->default(true);
            }

            if (! Schema::hasColumn('complaints', 'department')) {
                $table->string('department')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'assigned_to')) {
                $table->string('assigned_to')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'assigned_at')) {
                $table->timestamp('assigned_at')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'time_spent')) {
                $table->decimal('time_spent', 8, 2)->nullable();
            }

            if (! Schema::hasColumn('complaints', 'cost_incurred')) {
                $table->decimal('cost_incurred', 10, 2)->nullable();
            }

            if (! Schema::hasColumn('complaints', 'follow_up_required')) {
                $table->string('follow_up_required', 32)->nullable();
            }

            if (! Schema::hasColumn('complaints', 'follow_up_date')) {
                $table->date('follow_up_date')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'internal_notes')) {
                $table->text('internal_notes')->nullable();
            }

            if (! Schema::hasColumn('complaints', 'image_path')) {
                $table->string('image_path')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (! Schema::hasTable('complaints')) {
            return;
        }

        $columns = [
            'resolution',
            'actions_taken',
            'notify_student',
            'department',
            'assigned_to',
            'assigned_at',
            'resolved_at',
            'time_spent',
            'cost_incurred',
            'follow_up_required',
            'follow_up_date',
            'internal_notes',
            'image_path',
        ];

        $toDrop = array_values(array_filter($columns, function ($column) {
            return Schema::hasColumn('complaints', $column);
        }));

        if ($toDrop === []) {
            return;
        }

        Schema::table('complaints', function (Blueprint $table) use ($toDrop) {
            $table->dropColumn($toDrop);
        });
    }
}
