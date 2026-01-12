<?php

namespace App\Http\Controllers;

use App\Mail\VerifyAccount;
use App\Models\Favorite;
use App\Models\User;
use App\Models\UserResetToken;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthManager extends Controller
{

        // ĐĂNG KÍ NGƯỜI DÙNG

    public function login(){
        return view('Auth.login');
    }

    public function registration(){
        return view('Auth.registration');
    }

    public function registrationPost(Request $request, User $user){
        // thông báo hiện lỗi
        $message = [ 
            'required' => ':attribute không được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
            'unique' => ':attribute đã được sử dụng',
            'password_confirmation.same' => 'Xác nhận mật khẩu không chính xác'
        ];

    // xác nhận tính hợp lệ 
        $request->validate([
            'username'=>'required|min:4|unique:users',
            'email'=>'required|unique:users',
            'password'=>'required|min:4',
            'password_confirmation'=>'required|min:3|same:password'
        ], $message);

        // gán giá trị vừa nhập vào $data
        $data['username'] = $request->username;
        $data['email'] = $request->email;
        $data['password'] = Hash::make($request->password);

        if($acc = User::create($data)){
            $mail = Mail::to($acc->email);
            $mail->send(new VerifyAccount($acc));

            return view('Auth.verify');
        }
            return redirect(route('registration'))->with('error','Đã xảy ra lỗi khi đăng kí');


    }

        // Xác nhận email 1 lần
    public function verify($email){
        User::where('email', $email)->whereNULL('email_verified_at')->firstOrFail();
        User::where('email', $email)->update(['email_verified_at'=>date('Y-m-d')]);
        return redirect(route('login'))->with('success','Xác nhận email thành công, đăng nhập để tiếp tục');
    }

    public function loginPost(Request $request){

        //Xác thực dữ liệu thông qua rule và message
        $message = [
            'required' => ':attribute không được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
            
        ];

        $request->validate([
            'email'=>'required|exists:users',
            'password'=>'required|min:4',
        ], $message);

        $credentials = $request->only('email','password','email_verified_at',);
        
        //Kiểm tra xác nhận email trước khi đăng nhập
        $user = User::where('email', $request->email)->first();
        
        // kiểm tra tài khoản đã được tạo hoặc xác nhận 
        if($user && !$user->email_verified_at){
            return redirect(route('login'))->with('error','Tài khoản chưa được xác nhận hoặc chưa được tạo');
        }

        // Xác thực dữ liệu người dùng 
        if(Auth::attempt($credentials)){               
            // $user->save();
            return redirect(route('home'))->with('success','Đăng nhập thành công');
        }
            return redirect(route('login'))->with('error','Sai thông tin đăng nhập');
    }

    //đăng xuất
    public function logout(){
        Auth::logout();
        Session()->flush();
        return redirect()->route('home')->with('warning');
    }

        // ĐỔI / QUÊN / RESET MẬT KHẨU


    //Đổi mật khẩu
    public function changePass(){
        return view('Auth.password.change');
    }

    public function check_changePass(Request $request){
       
        $request->validate([
            'old_password' => ['required','min:4', function($attr,$value,$fail){
                if(!Hash::check($value, auth()->user()->password)){
                    $fail('Mật khẩu vừa nhập không chính xác');
                }
            }],
            'password'=> ['required','min:4'],
            'password_confirmation'=>'required|same:password'
        ]);

            User::find(Auth::id())->update([
                'password'=>bcrypt($request->password),
            ]);

            return redirect(route('User.Profile'))->with('success','Mật khẩu đã cập nhật thành công'); 

    }

    // Quên mật khẩu
    public function forgotPass(){
        return view('Auth.password.forgot');
    }

    public function check_forgotPass(Request $request){

        // Xác thực email người dùng
        $request->validate([
            'email'=>'required|exists:users',
        ]);

        // tạo token ngẫu nhiên
        $token = Str::random(30);

        //Lưu token này cùng với email người dùng và thời gian hiện tại vào bảng ‘password_reset_tokens
        DB::table('password_reset_tokens')->insert([
            'email'=> $request->email,
            'token'=> $token,
            'created_at'=> Carbon::now()
        ]);

        // gửi mail xác nhận đổi mk
        Mail::send('Auth.Mail.forgot-password', ['token' => $token], function($message) use($request){
            $message->to($request->email);
            $message->subject('Reset Password');
        });

        // trả về thành công
        return redirect()->back()->with('success','Email đã được gửi, vui lòng xác nhận');
    }




    // Đặt lại mật khẩu
    public function resetPass(string $token){
        return view('Auth.password.reset',compact('token'));
    }

    public function check_resetPass(Request $request, $token){
        $request->validate([
            'password' => 'required|min:4',
            'password_confirmation' => 'required|min:4|same:password'
        ]);

        $tokenData = UserResetToken::CheckToken($token);
        $token = $tokenData->user;
         
        // cập nhật mật khẩu
        $updatePass =  $token->update([
            'password' => Hash::make($request->password),
        ]);

        if($updatePass){
            UserResetToken::deleteToken($tokenData->token);

            return redirect(route('login'))->with('success','Mật khẩu đã đặt lại thành công');
        }
            return redirect()->back()->with('error','Có xuất hiện lỗi');
    
    }

    public function favorited(){
        $favorites = Favorite::where('users_id', Auth::user()->id)->get();

        return view('Auth.favorite',compact('favorites'));
    }

}
