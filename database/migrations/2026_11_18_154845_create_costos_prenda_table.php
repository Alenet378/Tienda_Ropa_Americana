<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('costos_prenda', function (Blueprint $table) {
            $table->integer('fardo_id');
            $table->foreign('fardo_id')
                ->references('id')
                ->on('fardos');

            $table->integer('prenda_id')->unique();

            $table->decimal('costo', 10, 2);
            $table->timestamp('created_at')->nullable()->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('costos_prenda');
    }
};