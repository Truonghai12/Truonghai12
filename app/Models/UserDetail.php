<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    protected $table = 'users_details';

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'day_birth',
        'month_birth',
        'year_birth',
        'password',
        'address',
        'gender',
        'avatar',
        'user_id',
    ];

    function getGenderAttribute($value){
        return $value == 1 ? 'Nam' : 'Nữ';
    }

    //Định nghĩa mqh 2 model: userDetail và user (1-1 or 1-n)
    public function user(){
        return $this->belongsTo(User::class);
    }
} 
