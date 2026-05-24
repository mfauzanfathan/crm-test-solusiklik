<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDealsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deals', function (Blueprint $table) {
    $table->id();

    $table->foreignId('lead_id')->constrained()->onDelete('cascade');
    $table->foreignId('user_id')->nullable()->constrained('users');

    // PRODUCT & SALES INFO
    $table->string('product_name')->nullable(); // ekskavator, genset, dll
    $table->decimal('omzet', 15, 2);

    // PAYMENT
    $table->string('payment_method')->nullable(); // cash / transfer / dll
    $table->enum('payment_type', ['full_payment', 'termin'])->default('full_payment');

    // DATE
    $table->date('transaction_date')->nullable();
    $table->integer('month')->nullable();
    $table->integer('year')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('deals');
    }
}
