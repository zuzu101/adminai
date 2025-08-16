<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceNotesTable extends Migration
{
    public function up()
    {
        Schema::create('service_notes', function (Blueprint $table) {
            $table->id();
            $table->string('note_number')->unique();
            $table->foreignId('device_id')->constrained()->onDelete('cascade');
            $table->text('diagnosis')->nullable();
            $table->text('actions_taken')->nullable();
            $table->string('parts_used')->nullable();
            $table->decimal('parts_cost', 10, 2)->default(0);
            $table->decimal('labor_cost', 10, 2)->default(0);
            $table->decimal('total_cost', 10, 2)->default(0);
            $table->decimal('final_cost', 10, 2)->default(0);
            $table->text('technician_notes')->nullable();
            $table->text('additional_notes')->nullable();
            $table->date('completion_date')->nullable();
            $table->boolean('is_printed')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_notes');
    }
}
