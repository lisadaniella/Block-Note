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
        // Cache table
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key', 191)->primary(); // longueur réduite pour compatibilité MySQL
            $table->mediumText('value');
            $table->integer('expiration');
            $table->charset = 'utf8';
            $table->collation = 'utf8_unicode_ci';
        });

        // Cache locks table
        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key', 191)->primary(); // longueur réduite
            $table->string('owner', 191);          // longueur réduite pour compatibilité
            $table->integer('expiration');
            $table->charset = 'utf8';
            $table->collation = 'utf8_unicode_ci';
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
