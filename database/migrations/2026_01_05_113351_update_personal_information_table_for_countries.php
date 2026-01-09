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
        Schema::table('personal_information', function (Blueprint $table) {
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('set null');
            $table->foreignId('nationality_id')->nullable()->constrained('countries')->onDelete('set null');
            $table->dropColumn(['country', 'nationality']);
        });
    }

    public function down(): void
    {
        Schema::table('personal_information', function (Blueprint $table) {
            $table->string('country')->nullable();
            $table->string('nationality')->nullable();
            $table->dropForeign(['country_id']);
            $table->dropForeign(['nationality_id']);
            $table->dropColumn(['country_id', 'nationality_id']);
        });
    }
};
