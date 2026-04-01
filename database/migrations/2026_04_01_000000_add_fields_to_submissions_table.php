<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('submissions', 'music_name')) {
                $table->string('music_name')->after('id');
            }
            if (!Schema::hasColumn('submissions', 'assignment_title')) {
                $table->string('assignment_title')->nullable()->after('music_name');
            }
            if (!Schema::hasColumn('submissions', 'status')) {
                $table->string('status')->default('pending')->after('assignment_title');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            if (Schema::hasColumn('submissions', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('submissions', 'assignment_title')) {
                $table->dropColumn('assignment_title');
            }
            if (Schema::hasColumn('submissions', 'music_name')) {
                $table->dropColumn('music_name');
            }
        });
    }
};