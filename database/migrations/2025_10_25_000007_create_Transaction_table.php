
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
        Schema::dropIfExists('Transaction');
        Schema::create('Transaction', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->increments('TransactionId');
            $table->unsignedInteger('UserId');
            $table->string('TransactionNumber', 45)->nullable();
            $table->decimal('TotalAmount', 24, 7)->nullable();
            $table->string('PaymentType', 45)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index(["UserId"], 'fk_Transaction_User1_idx');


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
        Schema::dropIfExists('Transaction');
    }
};
