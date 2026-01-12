<?php

namespace App\Http\Controllers;

use App\Mail\OrderMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Rating;
use App\Models\UserDetail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function checkout(){
        $products = Cart::where('users_id', Auth::user()->id)->get();
        $user = User::find(Auth::user()->id);

        $totalPrice = 0;
        foreach ($products as $product) {
            $totalPrice += $product->price * $product->quantity;
        }

        return view('Home.checkout',compact('totalPrice','user'));
    }

    public function checkoutHistory(){
        $user = Auth::user();
        $orders = Order::where('users_id', $user->id)->orderBy('created_at','DESC')->paginate(5);

        return view('Home.checkout-history',compact('user','orders'));
    }

    public function checkoutHistoryDetail(Order $Order, Product $product){
        $user = User::find(Auth::user()->id);

        $ratingAvg = Rating::where('product_id', $product->id)->avg('rating');

        $totalPricePerProduct = [];
        $totalPrice = 0;

        foreach ($Order->orderDetail as $orderDetail) {
            if (!isset($totalPricePerProduct[$orderDetail->product->name])) {
                $totalPricePerProduct[$orderDetail->product->name] = 0;
            }
            $totalPricePerProduct[$orderDetail->product->name] += $orderDetail->price * $orderDetail->quantity;
            $totalPrice += $orderDetail->price * $orderDetail->quantity;
        }

        
        $orderDetails = $Order->orderDetail;
        $reviews = []; // tạo mảng reviews lpưu trữ đánh giá sản phẩm mỗi người dùng

        foreach ($orderDetails as $orderDetail) {
            // Lấy đánh giá của người dùng hiện tại cho sản phẩm này
            $userReview = Rating::where('users_id',Auth::user()->id)
                                ->where('product_id', $orderDetail->product_id)
                                ->first();

            $reviews[$orderDetail->product_id] = $userReview; // product_id được chọn làm key

        }

        return view('Home.checkout-history-details',compact('user','Order','totalPricePerProduct','totalPrice','ratingAvg','reviews'));
    }

    
    public function checkoutSuccess(){

        return view('Home.order-success');
    }

    public function checkoutPost(Request $request){
        $user = User::with(['carts'])->where('id', Auth::user()->id)->first();
        // dd($user->carts);
        $message = [ 
            'required' => ':attribute khôn g được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
        ];

        $data = $request->validate([
            'first_name'=>'required|min:3',
            'last_name'=>'required',
            'email'=>'required|email',
            'phone'=>'required|min:9',
            'address'=>'required',
            'payment_method'=>'required',
        ], $message);

        $data = $request->only('first_name','last_name','email','phone','address','payment_method');
        $data['users_id'] = Auth::user()->id;

        $order = Order::create($data);

        if($order){
            $token = Str::random(25);

            foreach($user->carts as $cart){
                OrderDetail::create([
                    'order_id' => $order->id,	
                    'product_id' => $cart->product_id,	
                    'price' => $cart->price,	
                    'quantity' => $cart->quantity
                ]);
                $cart = Cart::where('users_id', $cart->users_id)->delete();
            }
            $order->token = $token;
            $order->save(); 
            Mail::to(Auth::user()->email)->send(new OrderMail($order, $token));

            return redirect()->route('order.checkoutSuccess');  
        }                     
    
        return redirect()->route('order.checkout');      

    }


    public function verifyOrder($token){
        // dd($token);
        $order = Order::where('token', $token)->first();

        if(!$order){
            return abort(404);
        } else{
            $order->token = null;
            $order->status = 1;
            $order->save();

            return redirect()->route('home')->with('order-success','ok');   
        }
          
    }

}
