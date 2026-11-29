<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $table->string('network_type')->nullable();
            $table->string('link_speed')->nullable();
            $table->string('cpu_model')->nullable();
            $table->boolean('transferable')->default(false);
            $table->text('additional_disks')->nullable();
        });
    }

    public function down(): void
    {
        // Preserve server information; recover using a verified backup.
    }
};
