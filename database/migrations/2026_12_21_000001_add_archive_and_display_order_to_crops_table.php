<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crops', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('display_order')->default(0);
            $table->index(['is_active', 'display_order']);
        });

        DB::table('crops')
            ->orderBy('name')
            ->orderBy('id')
            ->pluck('id')
            ->each(function ($id, $index) {
                DB::table('crops')->where('id', $id)->update(['display_order' => $index]);
            });
    }

    public function down(): void
    {
        Schema::table('crops', function (Blueprint $table) {
            $table->dropIndex(['is_active', 'display_order']);
            $table->dropColumn(['is_active', 'display_order']);
        });
    }
};
