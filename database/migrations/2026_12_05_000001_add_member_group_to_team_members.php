<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('team_members', 'member_group')) {
            Schema::table('team_members', function (Blueprint $table) {
                $table->string('member_group')->default('leadership')->after('organisation')->index();
            });
        }

        if (Schema::hasTable('menu_items')) {
            DB::table('menu_items')
                ->where('label', 'Council members')
                ->where('url', '/about#members')
                ->update(['url' => '/about/council-members', 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('menu_items')) {
            DB::table('menu_items')
                ->where('label', 'Council members')
                ->where('url', '/about/council-members')
                ->update(['url' => '/about#members', 'updated_at' => now()]);
        }

        if (Schema::hasColumn('team_members', 'member_group')) {
            Schema::table('team_members', function (Blueprint $table) {
                $table->dropColumn('member_group');
            });
        }
    }
};
