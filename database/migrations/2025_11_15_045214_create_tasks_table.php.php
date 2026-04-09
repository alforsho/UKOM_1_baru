<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->bigIncrements('tasks_id'); // Sesuai dengan: where('tasks_id', $id)
        
        // Sesuai dengan: 'lists_id' => 'required|exists:lists,lists_id'
        $table->unsignedBigInteger('lists_id'); 
        
        // Sesuai dengan: 'title' => $request->title
        $table->string('title'); 
        
        // Sesuai dengan logic toggle: 'done'/'pending'
        $table->enum('status', ['pending', 'progress', 'done'])->default('pending');
        
        $table->timestamps();

        // Menghubungkan ke tabel lists
        $table->foreign('lists_id')->references('lists_id')->on('lists')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tasks');
    }
}
