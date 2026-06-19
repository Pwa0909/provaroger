<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('postagens', function (Blueprint $table) {
        $table->id();
        $table->foreignId('categoria_id')->constrained('categorias');
        $table->string('autor');
        $table->string('titulo');
        $table->text('texto');
        $table->timestamps();
        $table->softDeletes();
});
}

public function down(): void
{
Schema::dropIfExists('postagens');
}
};      