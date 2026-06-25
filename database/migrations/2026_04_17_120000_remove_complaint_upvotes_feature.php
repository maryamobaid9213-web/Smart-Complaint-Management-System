<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Remove community upvotes: pivot table and denormalized counter on complaints.
     */
    public function up(): void
    {
        Schema::dropIfExists('complaint_upvotes');

        if (Schema::hasTable('complaints') && Schema::hasColumn('complaints', 'upvotes')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->dropColumn('upvotes');
            });
        }
    }

    /**
     * Recreate schema expected by older migrations (data not restored).
     */
    public function down(): void
    {
        if (Schema::hasTable('complaints') && ! Schema::hasColumn('complaints', 'upvotes')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->integer('upvotes')->default(0);
            });
        }

        if (! Schema::hasTable('complaint_upvotes')) {
            Schema::create('complaint_upvotes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('complaint_id');
                $table->string('student_id');
                $table->timestamps();
                $table->unique(['complaint_id', 'student_id']);
                $table->foreign('complaint_id')->references('complaint_id')->on('complaints')->onDelete('cascade');
            });
        }
    }
};
