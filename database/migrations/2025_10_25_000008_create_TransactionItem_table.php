
<?php
        /**
     *namespace Database\Migrations;
     */


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class  extends Migration
{
        /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('TransactionItem');
        Schema::create('TransactionItem', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->unsignedInteger('TransactionId');
            $table->unsignedInteger('ItemId');
            $table->integer('Quantity')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(["TransactionId"], 'fk_ItemStock_has_Transaction_Transaction1_idx');

            $table->index(["ItemId"], 'fk_ItemStock_has_Transaction_ItemStock1_idx');


            $table->foreign('ItemId')
                ->references('ItemId')->on('ItemStock')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('TransactionId')
                ->references('TransactionId')->on('Transaction')
                ->onDelete('no action')
                ->onUpdate('no action');
        });
 Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('TransactionItem');
    }
};
