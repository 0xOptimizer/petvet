<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->date('date');
            $table->time('time');
            $table->json('appointments'); // Stores multiple appointment UUIDs
            $table->string('created_by', 255);
            $table->string('updated_by', 255)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->string('pet_name');
            $table->string('iagd_number');
            $table->string('pet_species');
            $table->string('pet_breed');
            $table->enum('pet_gender', ['Male', 'Female']);
            $table->integer('pet_age');
            $table->string('pet_weight');
            $table->text('reason_for_consultation');
            $table->text('feeding_habits');
            $table->text('current_medications');
            $table->string('owner_name');
            $table->string('owner_contact_number');
            $table->string('owner_email');
            $table->json('attached_files')->nullable();
            $table->string('created_by', 255);
            $table->string('updated_by', 255)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->string('appointment_uuid', 255);
            $table->string('payment_method');
            $table->string('account_number')->nullable();
            $table->string('reference_number')->nullable();
            $table->decimal('amount', 20, 2);
            $table->string('currency', 3);
            $table->string('payment_proof')->nullable();
            $table->string('created_by', 255);
            $table->string('updated_by', 255)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('remarks', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->string('remark_for');
            $table->string('remark_for_uuid', 255);
            $table->text('remarks');
            $table->string('created_by', 255);
            $table->string('updated_by', 255)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('remarks');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('schedules');
    }
};