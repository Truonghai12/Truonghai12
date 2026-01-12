<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Favorite;
use App\Models\Product;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psy\CodeCleaner\FunctionContextPass;

class HomeController extends Controller
{


    public function home(){
        //lấy sản phẩm ra mắt sớm nhất
        $products = Product::orderBy('created_at','DESC')->limit(4)->get();
        
        //lấy sản phẩm có giá khuyến mãi và giá gốc chênh lệch nhất
        $sale_prods = Product::select(DB::raw('*, ABS(price - sale_price) as min_difference')) 
                        ->orderBy('min_difference','DESC')
                        ->limit(4)
                        ->get();
        
        $cheap_prods = Product::where('price','<', 20000000)
                            ->orWhere('sale_price','<', 20000000)
                            ->orderBy('quantity','DESC')
                            ->limit(4)
                            ->get();

        $suggest_prods = Product::inRandomOrder()->take(4)->get();

        return view('Home.landingPage',compact('products','sale_prods','cheap_prods','suggest_prods'));
    }

    public function index(Product $product){
        $cats = Category::orderby('id','ASC')->get();
        $prods = Product::orderby('id','DESC')->paginate(9);
        $rating = Rating::where('product_id', $product->id)->where('users_id', Auth::user()->id)->get();

        return view('Home.category',compact('cats','prods','rating'));
    }

    public function categories($id){
        $category = Category::find($id);

        $cats = Category::orderby('id','ASC')->get();
        $products = Product::where('category_id', $category->id)->get();

        return view('Home.Cats_prods',compact('cats','products','category'));
    }

    public function newProduct(){
        $products = Product::orderby('created_at','DESC')->paginate(9);

        return view('Home.category_newest_products',compact('products'));
    }

    public function saleProduct(){
        $sales = Product::select(DB::raw('*, ABS(price - sale_price) as min_difference')) 
                        ->orderBy('min_difference','DESC')
                        ->paginate(9);

        return view('Home.category_sale_products',compact('sales'));
    }

    public function product(Product $product){
        $prods_related = Product::where('category_id',$product->category_id)->limit(12)->get();
        $user = User::find(Auth::user()->id);
        $ratingAvg = Rating::where('product_id', $product->id)->avg('rating');
        // dd($ratingAvg);

        return view('Home.product-detail',compact('product','prods_related','user','ratingAvg'));
    }

    public function favorite(Product $product){
        $user_id = Auth::user()->id;

        $data = [
            'product_id' => $product->id,
            'users_id'=> $user_id
        ];

        $favorited = Favorite::where(['product_id' => $product->id, 'users_id' => Auth::user()->id])->first();

        if($favorited){
            $favorited->delete();
            return redirect()->back()->with(['favorite-delete' => 'ád']);
        } 
            Favorite::create($data);

            return redirect()->back()->with(['favorite-add' => 'ád']);
    }

}
