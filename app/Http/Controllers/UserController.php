<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function UserProfile(){
        $user = User::find(Auth::user()->id);
        return view('User.info')->with('user', $user);
    }

    public function add(){
        $user = User::find(Auth::user()->id);
        // return response()->json($user);
        return view('User.add')->with('user', $user);
    }

    public function store(Request $request){
    
        $data_detail = $request->only(
            'first_name',
            'last_name',
            'phone',
            'day_birth',
            'month_birth',
            'year_birth',
            'address',
            'user_id',
            'gender'
        );

        $data_payment = $request->only(
            'card_name',
            'card_number',
            'expire_date',
            'cvv_code',
            'users_id'	
        );


        //Trỏ user_id đến id của bảng user
        $data_detail['user_id'] = Auth::user()->id;
        $data_payment['users_id'] = Auth::user()->id;

        $check1 = UserDetail::updateOrCreate(['user_id'=>Auth::user()->id], $data_detail);
        $check2 = UserPayment::updateOrCreate(['users_id'=>Auth::user()->id], $data_payment);
        
        if($check2 && $check1){
            return redirect(route('User.Profile'));
        }
            return redirect(route('User.add'))->with('errors','Đã xảy ra thêm thông tin');

    }

    public function userReview(Request $request){
        // dd($request);
        $data = $request->only('comment','rating','users_id','product_id');
        $data['users_id'] = Auth::user()->id;
       
         Rating::updateOrCreate(
            ['users_id' => $data['users_id'], 'product_id' => $data['product_id']],
            ['comment' => $data['comment'], 'rating' => $data['rating']]
        );

            return redirect()->back()->with('review-success','ok');
    }

   
}
