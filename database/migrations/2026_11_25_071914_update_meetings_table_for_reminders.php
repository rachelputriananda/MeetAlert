<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->string('repeat_type')
                ->default('sekali');

            $table->integer('reminder_before_minutes')
                ->default(0);

            $table->time('end_time')->nullable()->change();
            $table->string('location')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->dropColumn([
                'repeat_type',
                'reminder_before_minutes',
            ]);

            $table->time('end_time')->nullable(false)->change();
            $table->string('location')->nullable(false)->change();
        });
    }
};
