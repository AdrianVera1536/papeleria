<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('productos', function (Blueprint $table) {
        $table->string('descripcion')->nullable()->after('precio'); // columna opcional
        $table->integer('existencias')->default(0)->after('descripcion'); // cantidad inicial 0
    });
}

public function down()
{
    Schema::table('productos', function (Blueprint $table) {
        $table->dropColumn(['descripcion', 'existencias']);
    });
}

};
