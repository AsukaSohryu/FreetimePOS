<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        "UserId",
        "TransactionNumber",
        "TotalAmount",
        "PaymentType"
    ];

    protected $table = 'transaction';

    protected $primaryKey = 'TransactionId';

    public function user(){

        return $this->belongsTo(User::class, 'UserId');
    }

    public function ItemStock(){

        return $this->belongsToMany(itemStock::class, 'TransactionItem', 'TransactionId', 'ItemId')
            ->withPivot('Quantity')
            ->withTimestamps();
    }
}
