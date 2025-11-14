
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
        Schema::dropIfExists('ItemStock');
        Schema::create('ItemStock', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('ItemId');
            $table->unsignedInteger(column: 'UserId');
            $table->unsignedInteger('CategoryId');
            $table->string('ItemName', 45)->nullable();
            $table->integer('ItemQuantity')->nullable();
            $table->decimal('ItemPrice', 24, 7)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(["CategoryId"], 'fk_ItemStock_ItemCategory_idx');

            $table->index(["UserId"], 'fk_ItemStock_User1_idx');


            $table->foreign('CategoryId')
                ->references('CategoryId')->on('ItemCategory')
                ->onDelete('no action')
                ->onUpdate('no action');

            $table->foreign('UserId')
                ->references('UserId')->on('User')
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
        Schema::dropIfExists('ItemStock');
    }
};
