<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'stock',
    ];

    // Relation: one product has many transactions
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
