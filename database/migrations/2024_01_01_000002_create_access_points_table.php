<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('access_points', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('ip_address', 45);
            $table->string('location', 150)->nullable();
            $table->string('snmp_community', 100)->default('public');
            $table->enum('snmp_version', ['1', '2c', '3'])->default('2c');
            $table->integer('snmp_port')->default(161);
            $table->string('oid_in_octets', 100)->nullable()->default('1.3.6.1.2.1.2.2.1.10.1');
            $table->string('oid_out_octets', 100)->nullable()->default('1.3.6.1.2.1.2.2.1.16.1');
            $table->string('oid_if_status', 100)->nullable()->default('1.3.6.1.2.1.2.2.1.8.1');
            $table->string('oid_client_count', 100)->nullable();
            $table->string('oid_system_name', 100)->nullable()->default('1.3.6.1.2.1.1.5.0');
            $table->string('oid_system_uptime', 100)->nullable()->default('1.3.6.1.2.1.1.3.0');
            $table->string('oid_system_description', 100)->nullable()->default('1.3.6.1.2.1.1.1.0');
            $table->boolean('is_active')->default(true);
            $table->enum('last_status', ['up', 'down', 'unknown'])->default('unknown');
            $table->bigInteger('last_in_octets')->unsigned()->nullable();
            $table->bigInteger('last_out_octets')->unsigned()->nullable();
            $table->integer('last_client_count')->nullable();
            $table->double('last_in_bps')->default(0);
            $table->double('last_out_bps')->default(0);
            $table->dateTime('last_checked_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('access_points');
    }
};
