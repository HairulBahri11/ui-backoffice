<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentNotesTable extends Migration
{
    public function up()
    {
        Schema::create('student_notes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('student_id');
            $table->string('author_type', 20);
            $table->integer('author_id');
            $table->string('author_name');
            $table->text('content');
            $table->timestamps();

            $table->index(['student_id', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_notes');
    }
}
