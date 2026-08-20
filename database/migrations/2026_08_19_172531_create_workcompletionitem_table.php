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
        Schema::create('workcompletionitem', function (Blueprint $table) {

            $table->unsignedInteger('IDM');

            $table->integer('Ordinal');

            $table->integer('Qty');

            $table->decimal('Weight', 15, 2)
                ->default(0);

            $table->unsignedBigInteger('LinkID')
                ->nullable();

            $table->integer('LinkOrd')
                ->nullable();

            $table->unsignedInteger('FG');

            $table->primary([
                'IDM',
                'Ordinal'
            ]);

            $table->foreign('IDM')
                ->references('ID')
                ->on('workcompletion')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('FG')
                ->references('Id_product')
                ->on('product')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workcompletionitem');
    }
};
