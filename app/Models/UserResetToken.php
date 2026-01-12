<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserResetToken extends Model
{
    use HasFactory;

    protected $primaryKey = 'email'; 
    protected $table = 'password_reset_tokens';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'token',
        'created_at'
    ];

    public function user(){
        return $this->hasOne(User::class, 'email', 'email');
    }

    // Tối ưu hóa truy vấn thông qua model scope
    public function scopeCheckToken($query, $token){
        return $query->where('token', $token)->firstOrFail();
    }

    //phần đổi mật khẩu - xóa token
    public static function deleteToken($token){
        // Tìm token trong cơ sở dữ liệu
        $tokenData = self::where('token', $token)->first();
    
        // Kiểm tra xem token có tồn tại không
        if($tokenData){
            // Xóa token
            $tokenData->delete();
            return true;
        } else {
            // Token không tồn tại
            return false;
        }
    }


}
