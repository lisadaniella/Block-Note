<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table users
        Schema::table('users', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('password');
            $table->text('bio')->nullable()->after('photo');
        });

        // Table notes
        Schema::table('notes', function (Blueprint $table) {
            $table->string('couleur')->nullable()->after('image');
            $table->boolean('favori')->default(false)->after('couleur');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['photo', 'bio']);
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn(['couleur', 'favori']);
        });
    }
};
