<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('master_items', function (Blueprint $table) {
            if (!Schema::hasColumn('master_items', 'foto')) {
                $table->string('foto')->nullable()->after('jenis');
            }
        });

        if (!Schema::hasTable('kategori_items')) {
            Schema::create('kategori_items', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->string('nama');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('kategori_item_master_item')) {
            Schema::create('kategori_item_master_item', function (Blueprint $table) {
                $table->id();
                $table->foreignId('master_item_id')->constrained('master_items')->onDelete('cascade');
                $table->foreignId('kategori_item_id')->constrained('kategori_items')->onDelete('cascade');
                $table->timestamps();
                $table->unique(['master_item_id', 'kategori_item_id'], 'item_kategori_unique');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('kategori_item_master_item');
        Schema::dropIfExists('kategori_items');

        Schema::table('master_items', function (Blueprint $table) {
            if (Schema::hasColumn('master_items', 'foto')) {
                $table->dropColumn('foto');
            }
        });
    }
};
