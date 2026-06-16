<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGrupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grups', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });
        
        Schema::create('grup_mentee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grup_id')->constrained()->cascadeOnDelete();
            $table->foreignId('mentee_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['grup_id', 'mentee_id']); // biar tidak dobel
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('grups');
        Schema::dropIfExists('grup_mentee');
    }
}
