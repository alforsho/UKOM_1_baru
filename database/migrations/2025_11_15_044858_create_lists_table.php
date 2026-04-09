<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lists', function (Blueprint $table) {
            // Kita gunakan bigIncrements agar namanya menjadi 'lists_id'
            // Ini sesuai dengan: ->where('lists_id', $id) di Controller
            $table->bigIncrements('lists_id'); 
            
            $table->string('name'); // Nama list
            
            // Kolom priority: Sesuai dengan: FIELD(priority, 'tinggi', 'sedang', 'rendah')
            $table->enum('priority', ['tinggi', 'sedang', 'rendah'])->default('sedang');
            
            // Kolom date: Sesuai dengan: ->orderBy('date', 'ASC')
            $table->date('date'); 

            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lists');
    }
}