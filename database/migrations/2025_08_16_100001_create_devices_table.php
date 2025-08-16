<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDevicesTable extends Migration
{
    public function up()
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->string('service_number')->unique();
            $table->foreignId('customer_id')->constrained('pelanggan')->onDelete('cascade');
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->string('device_name');
            $table->string('serial_number');
            $table->text('complaint');
            $table->string('accessories')->nullable();
            $table->text('condition_notes')->nullable();
            $table->text('technician_notes')->nullable();
            $table->decimal('estimated_cost', 10, 2)->nullable();
            $table->enum('status', ['baru_masuk', 'sedang_dikerjakan', 'selesai'])->default('baru_masuk');
            $table->date('date_received');
            $table->date('estimated_completion')->nullable();
            $table->date('actual_completion')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('devices');
    }
}
