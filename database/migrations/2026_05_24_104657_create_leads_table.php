<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
    $table->id();

    $table->foreignId('division_id')->constrained();
    $table->foreignId('user_id')->nullable()->constrained('users');

    $table->string('name');
    $table->string('whatsapp');
    $table->string('email')->nullable();

    $table->string('institution')->nullable();
    $table->string('domicile')->nullable();

    $table->text('needs')->nullable();

    $table->string('lead_source')->nullable();

    $table->enum('status', [
        'New',
        'Contacted',
        'Cold',
        'Potential',
        'Hot'
    ])->default('New');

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
        Schema::dropIfExists('leads');
    }
}
