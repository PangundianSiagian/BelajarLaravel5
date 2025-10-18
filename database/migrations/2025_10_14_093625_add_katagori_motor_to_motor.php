<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('motor', function (Blueprint $table) {
            $table->foreignId('katagori_motor_id')->nullable()->constrained('katagori_motor')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('motor', function (Blueprint $table) {
            //
        });
    }
};
