<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('confession_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('confession_id')
                ->constrained('confessions')
                ->restrictOnDelete();
            $table->string('response', 30)->index();
            $table->text('optional_message')->nullable();
            $table->timestamps();

            // Enforce single voluntary response per confession to prevent duplicate submissions.
            $table->unique('confession_id', 'uq_confession_responses_confession_id');
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb', 'pgsql'], true)) {
            DB::statement(
                "ALTER TABLE confession_responses ADD CONSTRAINT chk_confession_response CHECK (response IN ('yes', 'no', 'need_time'))"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('confession_responses');
    }
};
