<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Track real non-bot opens of public Project Luna links for the private admin dashboard.
     */
    public function up(): void
    {
        Schema::create('link_visits', function (Blueprint $table): void {
            $table->id();
            $table->string('page', 40)->index();
            $table->foreignId('confession_id')
                ->nullable()
                ->constrained('confessions')
                ->nullOnDelete();
            $table->string('visitor_token', 64)->nullable()->index();
            $table->string('device_type', 20)->nullable();
            $table->string('browser', 40)->nullable();
            $table->string('referrer_host', 120)->nullable();
            $table->timestamp('opened_at')->useCurrent()->index();
        });
    }

    /**
     * Drop the link_visits tracking table.
     */
    public function down(): void
    {
        Schema::dropIfExists('link_visits');
    }
};
