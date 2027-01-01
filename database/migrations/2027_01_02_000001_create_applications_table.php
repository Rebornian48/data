<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('fans')->comment('fans = Buatan Fans, official = Resmi JKT48');
            $table->string('category')->comment('Android App / Web App / Portal / Game / Bot Telegram / dsb.');
            $table->string('name');
            $table->string('developer')->nullable()->comment('Pengembang aplikasi');
            $table->string('url');
            $table->string('status')->default('active')->comment('active / maintenance / archived / discontinued');
            $table->date('last_updated')->nullable()->comment('Tanggal terakhir update');
            $table->text('notes')->nullable()->comment('Catatan tambahan');
            $table->integer('position')->default(0);
            $table->timestamps();

            $table->index('type');
            $table->index('category');
            $table->index('status');
            $table->index(['type', 'category', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
