<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('frames', function (Blueprint $table) {

            $table->integer('photo_x')->default(40);
            $table->integer('photo_y')->default(40);
            $table->integer('photo_width')->default(420);
            $table->integer('photo_height')->default(420);

        });
    }

    public function down(): void
    {
        Schema::table('frames', function (Blueprint $table) {

            $table->dropColumn([
                'photo_x',
                'photo_y',
                'photo_width',
                'photo_height'
            ]);

        });
    }
};