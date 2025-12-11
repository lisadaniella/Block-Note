<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            //  Renommer utilisateur_id en user_id si existant
            if (Schema::hasColumn('notes', 'utilisateur_id')) {
                $table->renameColumn('utilisateur_id', 'user_id');
            }

            //  Ajouter statut (public / prive)
            if (!Schema::hasColumn('notes', 'statut')) {
                $table->string('statut')->default('prive');
            }

            //  Ajouter image (facultative)
            if (!Schema::hasColumn('notes', 'image')) {
                $table->string('image')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            if (Schema::hasColumn('notes', 'user_id')) {
                $table->renameColumn('user_id', 'utilisateur_id');
            }

            if (Schema::hasColumn('notes', 'statut')) {
                $table->dropColumn('statut');
            }

            if (Schema::hasColumn('notes', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
};
