<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\returnSelf;

class Product extends Model
{
    use HasFactory;

    public $appends = ['Favorite'];

    protected $table = 'products';

    protected $fillable = [
        'name',
        'price',
        'sale_price',
        'description',
        'status',
        'image',
        'purpose',
        'category_id',
        'quantity'
    ];
    

    // Dùng accessor để chuyển đổi giá trị
    // đổi dữ liệu int -> string (status)
     public function getStatusAttribute($value){
        if($value == '1'){
            return 'Mới';
        }
            return 'Cũ';
    }

    // quan hệ giữa các model
    public function getFavoriteAttribute(){
        $favorite = Favorite::where(['product_id' => $this->id, 'users_id' => Auth::user()->id])->first();
        return $favorite ? true :false;
    }

    public function productImages(){
        return $this->hasMany(ProductImage::class,'product_id','id');
    }

    public function favorite(){
        return $this->hasMany(Favorite::class,'product_id','id');
    }

    public function category(){
        return $this->belongsTo(Category::class,'category_id','id');
    }

    public function review(){
        return $this->hasOne(Rating::class,'product_id','id');
    }
    
}
 