<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'square_item_id')) {
                $table->string('square_item_id', 150)->nullable();
            }

            if (!Schema::hasColumn('products', 'square_item_version')) {
                $table->string('square_item_version', 100)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'square_item_id')) {
                $table->dropColumn('square_item_id');
            }

            if (Schema::hasColumn('products', 'square_item_version')) {
                $table->dropColumn('square_item_version');
            }
        });
    }
}
