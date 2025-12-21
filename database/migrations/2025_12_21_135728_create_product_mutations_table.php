<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_mutations', function (Blueprint $table) {
            $table->id();
            $table->dateTime('tanggal');
            $table->string('jenis_mutasi', 10);
            $table->unsignedBigInteger('jumlah')->default(0);
            $table->string('keterangan', 255);

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->unsignedBigInteger('product_location_id');
            $table->foreign('product_location_id')
                ->references('id')
                ->on('product_locations')
                ->restrictOnDelete();

            $table->timestamp('created_at')->nullable()->default(now());
            $table->unsignedBigInteger('created_by')->nullable()->default(0);

            $table->timestamp('updated_at')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamp('deleted_at')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_mutations');
    }
};
