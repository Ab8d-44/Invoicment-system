<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->decimal('salary', 10, 2)->default(0); // NEW: Salary property
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('drivers');
    }
};
