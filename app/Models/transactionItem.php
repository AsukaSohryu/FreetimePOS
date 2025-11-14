<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class transactionItem extends Model
{
    use HasFactory;

    protected $fillable = [
        "TransactionId",
        "ItemId",
        "Quantity"
    ];

    protected $table = 'TransactionItem';
}
