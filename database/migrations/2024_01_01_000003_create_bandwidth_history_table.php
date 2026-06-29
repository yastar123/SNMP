<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bandwidth_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('access_point_id')->constrained('access_points')->cascadeOnDelete();
            $table->bigInteger('in_octets')->unsigned()->default(0);
            $table->bigInteger('out_octets')->unsigned()->default(0);
            $table->double('in_bps')->default(0);
            $table->double('out_bps')->default(0);
            $table->enum('status', ['up', 'down'])->default('up');
            $table->integer('client_count')->default(0);
            $table->dateTime('recorded_at');
            $table->index(['access_point_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bandwidth_history');
    }
};
