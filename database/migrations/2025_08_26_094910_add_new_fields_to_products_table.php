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
        Schema::table('products', function (Blueprint $table) {
            $table->longText('description_long')->nullable();
            $table->string('energy_efficiency')->unique()->nullable();
            $table->string('recyclability')->nullable();
            $table->string('lifespan')->nulllable();
            $table->boolean('carbon_neutral')->nullable();
            $table->string('conscious_score')->nullable();
            $table->string('epeat_rating')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'description_long',
                'energy_efficiency',
                'recyclability',
                'lifespan',
                'carbon_neutral',
                'conscious_score',
                'epeat_rating',
            ]);
        });
    }
};
