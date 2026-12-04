<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE `wards` MODIFY `name` VARCHAR(120) NOT NULL');
        Schema::table('wards', function (Blueprint $table) {
            if (!Schema::hasColumn('wards', 'ward_code')) {
                $table->string('ward_code', 30)->nullable()->after('id')->index();
            }
        });
    }

    public function down()
    {
        Schema::table('wards', function (Blueprint $table) {
            if (Schema::hasColumn('wards', 'ward_code')) {
                $table->dropIndex(['ward_code']);
                $table->dropColumn('ward_code');
            }
        });
        DB::statement('ALTER TABLE `wards` MODIFY `name` VARCHAR(50) NOT NULL');
    }
};
