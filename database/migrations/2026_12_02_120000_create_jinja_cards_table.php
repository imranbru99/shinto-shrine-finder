<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jinja_cards', function (Blueprint $table) {
            $table->id();
            $table->string('shrine_name');
            $table->string('kami_name');
            $table->string('city_name');
            $table->string('hours_text');
            $table->date('checked_on')->nullable();
            $table->boolean('visited')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jinja_cards');
    }
};
