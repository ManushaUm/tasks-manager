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
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('priority', 16)->default('Medium')->after('status');
            $table->string('tag', 50)->nullable()->after('priority');

            $table->index(['user_id', 'priority']);
            $table->index(['user_id', 'tag']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'priority']);
            $table->dropIndex(['user_id', 'tag']);
            $table->dropColumn(['priority', 'tag']);
        });
    }
};
