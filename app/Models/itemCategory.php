<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class itemCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        "CategoryName"
    ] ;

    protected $table = "ItemCategory";

    protected $primaryKey = 'CategoryId';
}
