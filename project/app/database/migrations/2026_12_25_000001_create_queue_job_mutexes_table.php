<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('queue_job_mutexes', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->string('owner');
            $table->unsignedBigInteger('expires_at');
        });
    }

    public function down(): void { Schema::dropIfExists('queue_job_mutexes'); }
};
