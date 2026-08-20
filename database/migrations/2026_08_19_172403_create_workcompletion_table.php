<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('workcompletion', function (Blueprint $table) {
            $table->increments('ID');

            $table->text('Remarks')->nullable();

            // HARUS unsignedInteger
            $table->unsignedInteger('Employee');

            $table->date('TransDate');

            $table->string('Process', 10);

            $table->string('WorkAllocation', 25);

            $table->foreign('Employee')
                ->references('Id_employee')
                ->on('employee')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workcompletion');
    }
};
