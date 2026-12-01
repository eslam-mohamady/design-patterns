<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedInteger('price_cents');
            $t->unsignedInteger('capacity');
            $t->unsignedInteger('sold')->default(0);
            $t->date('starts_on');
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('events'); }
};
