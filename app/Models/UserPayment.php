<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPayment extends Model
{
    use HasFactory;

    protected $table = 'users_payment';

    protected $fillable = [
        'card_name',
        'payment_method',
        'card_number',
        'expire_date',
        'cvv_code',
        'users_id'	
    ];

    //Định nghĩa mqh 2 model: userDetail và user (1-1 or 1-n)
    public function user(){
        return $this->belongsTo(User::class,'users_id','id');
    }
}
