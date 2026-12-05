<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sso_apps') && !Schema::hasColumn('sso_apps', 'is_direct_link')) {
            Schema::table('sso_apps', function (Blueprint $table) {
                $table->boolean('is_direct_link')->default(false)->after('is_active');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sso_apps') && Schema::hasColumn('sso_apps', 'is_direct_link')) {
            Schema::table('sso_apps', function (Blueprint $table) {
                $table->dropColumn('is_direct_link');
            });
        }
    }
};
