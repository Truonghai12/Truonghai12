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

        foreach ($products as $prods){
            $rating =  Rating::where('product_id', $prods->id);      
            $ratings =  $rating->get('rating');
            $ratingAvg = $rating->avg('rating');
            // dd($ratingAvg);
        }
        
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

        return view('Home.landingPage',compact('products','sale_prods','cheap_prods','suggest_prods','ratings','ratingAvg'));
    }

    public function index(Product $product){
        $cats = Category::orderby('id','ASC')->get();
        $prods = Product::orderby('id','DESC')->paginate(9);

        // lấy giá trị rating cho từng sản phẩm
        foreach ($prods as $prod){
            $rating =  Rating::where('product_id', $product->id);
            $prod->ratings =  $rating->get('rating');
            $prod->ratingAvg = $rating->avg('rating');
            $prod->userReviewCount = $rating->count();
            // dd($prod->ratings);
        }

        return view('Home.category',compact('cats','prods'));
    }


    public function search(Request $request){
        $search = $request->input('search');

        $categories = [
            2 => 'Dell',
            3 => 'Lenovo',
            4 => 'Lenovo',
            5 => 'Acer',
            6 => 'SamSung',
            7 => 'Gigabyte',
            9 => 'Asus',
        ];

        $categoryId = array_search($search,$categories);
        
        $products = Product::where('name','like',"$search%")
                        ->orWhere('category_id',$categoryId)
                        ->get();

        return view('include.search-result',compact('products'));
    }

    public function viewSearch(Request $request){
        $search = $request->input('search');

        $products = Product::where('name','like',"$search%")
        ->limit(5)
        ->get();

        return view('Home.search_view',compact('products'));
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
        $rating =  Rating::where('product_id', $product->id);  
        $prods_related = Product::where('category_id',$product->category_id)->limit(12)->get();
        $related_prods = Product::inRandomOrder()->limit(4)->get();
        
        $ratings =  $rating->get('rating');
        $ratingAvg = $rating->avg('rating');  
        $userReviews = $rating->get();
        $userReviewCount = $rating->count();
        // dd($rating);

        return view('Home.product-detail',compact('product','prods_related','userReviews','ratingAvg','userReviewCount','ratings','related_prods'));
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
