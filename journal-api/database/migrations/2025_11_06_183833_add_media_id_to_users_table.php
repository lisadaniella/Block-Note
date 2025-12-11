<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajoute une colonne media_id nullable après 'password'
            if (!Schema::hasColumn('users', 'media_id')) {
                $table->unsignedBigInteger('media_id')->nullable()->after('password');
                $table->foreign('media_id')
                      ->references('id')
                      ->on('medias')
                      ->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'media_id')) {
                $table->dropForeign(['media_id']);
                $table->dropColumn('media_id');
            }
        });
    }
};
