<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class itemStock extends Model
{
    use HasFactory;

    protected $fillable = [
        "UserId",
        "CategoryId",
        "ItemName",
        "ItemQuantity",
        "ItemPrice"
    ] ;

    protected $table = "ItemStock";

    protected $primaryKey = "ItemId";

    public function user(){

        return $this->belongsTo(User::class, 'UserId');
    }
    
    public function category(){

        return $this->belongsTo(itemCategory::class, 'CategoryId');
    }

    public function transaction(){

        return $this->belongsToMany(transaction::class, 'TransactionItem', 'ItemId', 'TransactionId')
            ->withPivot('Quantity');
            // ->withTimestamps();
    }
}
