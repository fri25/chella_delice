<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Retours clients ajoutés par la pâtissière : photo (capture WhatsApp, photo envoyée par la cliente…),
 * provenance, et note facultative (une capture n'a pas toujours d'étoiles).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('comment');
            $table->string('source', 30)->nullable()->after('photo');
            $table->unsignedTinyInteger('rating')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['photo', 'source']);
        });
    }
};
