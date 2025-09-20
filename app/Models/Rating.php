<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    //
    protected $fillable = ['user_id', 'product_id', 'rating_value', 'comment'];


    public function user()
    {
        return $this->belongsTo(Userr::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
