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
   if (!Schema::hasColumn('flights', 'price')) {
        Schema::table('flights', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->after('destination');
        });
    }
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn('price');
            });
    }
};
