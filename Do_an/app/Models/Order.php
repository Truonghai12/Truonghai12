<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $appends = ['totalPrice'];
    protected $table = 'orders';

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'address',
        'users_id',
        'status',
        'payment_method',
        'token'
    ];

    public function getPaymentMethodAttribute($value){
        return $value == 1 ? 'Chuyển tiền ngân hàng' : 'Giao hàng trực tiếp';
    }

    public function userDetail(){
        return $this->belongsTo(UserDetail::class,'users_id','id');
    }

    public function user(){
        return $this->belongsTo(User::class,'users_id','id');
    }

    public function orderDetail(){
        return $this->hasMany(OrderDetail::class,'order_id','id');
    }

    public function getTotalPriceAttribute(){
        $totalPrice = 0;
        foreach($this->orderDetail as $details){
            $totalPrice += $details->price * $details->quantity;
        }

        return $totalPrice;
    }
}
