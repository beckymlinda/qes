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
        Schema::table('institution_applicants', function (Blueprint $table) {
            $table->foreignId('nationality_id')->nullable()->constrained('countries')->onDelete('set null');
            $table->dropColumn('nationality');
        });
    }

    public function down(): void
    {
        Schema::table('institution_applicants', function (Blueprint $table) {
            $table->string('nationality')->nullable();
            $table->dropForeign(['nationality_id']);
            $table->dropColumn('nationality_id');
        });
    }
};
