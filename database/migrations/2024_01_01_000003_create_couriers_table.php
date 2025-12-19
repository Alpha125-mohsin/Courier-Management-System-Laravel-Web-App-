<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCouriersTable extends Migration
{
    public function up()
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_no')->unique();
            $table->foreignId('sender_id')->constrained('customers');
            $table->foreignId('receiver_id')->constrained('customers');
            $table->foreignId('agent_id')->constrained('agents');
            $table->string('from_branch');
            $table->string('to_branch');
            $table->decimal('weight', 8, 2);
            $table->string('courier_type');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->date('booking_date');
            $table->date('expected_delivery_date');
            $table->date('actual_delivery_date')->nullable();
            $table->enum('payment_status', ['paid', 'unpaid', 'partial'])->default('unpaid');
            $table->enum('status', ['booked', 'in_transit', 'out_for_delivery', 'delivered', 'cancelled'])->default('booked');
            $table->string('current_location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('couriers');
    }
}