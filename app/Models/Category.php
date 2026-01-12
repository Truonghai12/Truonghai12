<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'brand_categories';

    protected $fillable = [
        'name',
        'status',

    ];

    public function getStatusAttribute($value){
        return $value == 1 ? 'Còn hàng' : 'Hết hàng';
    }

    public function product(){
        return $this->hasMany(Product::class,'category_id','id');
    }
}
