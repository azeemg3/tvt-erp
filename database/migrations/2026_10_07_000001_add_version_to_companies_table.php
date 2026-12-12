<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddVersionToCompaniesTable extends Migration
{
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            if (!Schema::hasColumn('companies', 'version')) {
                $table->string('version', 50)->nullable()->after('powered_by');
            }
        });

        $company = DB::table('companies')->orderBy('id')->first();
        if ($company && empty($company->version ?? null)) {
            DB::table('companies')->where('id', $company->id)->update([
                'version' => '0.0.1',
                'updated_at' => now(),
            ]);
        }
    }

    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            if (Schema::hasColumn('companies', 'version')) {
                $table->dropColumn('version');
            }
        });
    }
}
