<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Allow multiple voluntary responses per confession so recipients can send
     * follow-up notes or updated answers while keeping prior response history.
     */
    public function up(): void
    {
        Schema::table('confession_responses', function (Blueprint $table): void {
            $table->index('confession_id', 'idx_confession_responses_confession_id');
            $table->dropUnique('uq_confession_responses_confession_id');
        });
    }

    /**
     * Restore the single-response unique constraint when rolling back.
     */
    public function down(): void
    {
        Schema::table('confession_responses', function (Blueprint $table): void {
            $table->unique('confession_id', 'uq_confession_responses_confession_id');
            $table->dropIndex('idx_confession_responses_confession_id');
        });
    }
};
