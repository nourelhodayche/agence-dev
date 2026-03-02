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
        // Ajout des champs à la table services
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'icon')) {
                $table->string('icon')->nullable();
            }
            if (!Schema::hasColumn('services', 'redirect_route')) {
                $table->string('redirect_route')->nullable();
            }
            if (!Schema::hasColumn('services', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        // Ajout des champs à la table service_packs
        Schema::table('service_packs', function (Blueprint $table) {
            if (!Schema::hasColumn('service_packs', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Suppression des champs de la table services
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['icon', 'redirect_route', 'is_active']);
        });

        // Suppression des champs de la table service_packs
        Schema::table('service_packs', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
