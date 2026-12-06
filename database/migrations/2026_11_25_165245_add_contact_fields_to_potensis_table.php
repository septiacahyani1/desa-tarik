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
    Schema::table('potensis', function (Blueprint $table) {
        $table->string('alamat')->nullable()->after('deskripsi');
        $table->string('no_wa', 20)->nullable()->after('alamat');
        $table->text('link_maps')->nullable()->after('no_wa');
    });
}

public function down(): void
{
    Schema::table('potensis', function (Blueprint $table) {
        $table->dropColumn(['alamat', 'no_wa', 'link_maps']);
    });
    }
};
