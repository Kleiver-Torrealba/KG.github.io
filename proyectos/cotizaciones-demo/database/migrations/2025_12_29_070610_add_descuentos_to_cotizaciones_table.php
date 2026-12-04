<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            if (!Schema::hasColumn('cotizaciones', 'descuento_usd')) {
                $table->decimal('descuento_usd', 15, 2)->default(0);
            }

            if (!Schema::hasColumn('cotizaciones', 'descuento_bs')) {
                $table->decimal('descuento_bs', 15, 2)->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('cotizaciones', function (Blueprint $table) {
            if (Schema::hasColumn('cotizaciones', 'descuento_usd')) {
                $table->dropColumn('descuento_usd');
            }

            if (Schema::hasColumn('cotizaciones', 'descuento_bs')) {
                $table->dropColumn('descuento_bs');
            }
        });
    }
};
