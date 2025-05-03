<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->decimal('total_cost', 10, 2)->default(0); 
            $table->dateTime('billed_date')->nullable();
            $table->dateTime('paid_date')->nullable();
            $table->date('delivered_date')->nullable(); 
            $table->text('description')->nullable();
            $table->decimal('remaining', 10, 2)->default(0);
            $table->decimal('paid', 10, 2)->default(0);
            $table->string('status')->default('Pending'); 
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('invoices');
    }
};

