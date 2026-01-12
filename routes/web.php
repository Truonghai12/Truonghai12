<?php
Route::get('/', function () {
    return redirect()->route('home');
});

use App\Http\Controllers\AuthCustomer;
use App\Http\Controllers\AuthManager;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryManager;
use App\Http\Controllers\Controller;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductManager;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserManager;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

    Route::get('/search',[HomeController::class,'search'])->name('product.search');
    Route::post('/product/search-result',[HomeController::class,'viewSearch'])->name('product.viewSearch');
    
//truy cập dưới dạng Admin
route::prefix('admin')->middleware('auth','authAdmin')->group(function(){
    Route::resource('categories',CategoryManager::class);
    Route::resource('products',ProductManager::class);
    Route::get('products-image-delete/{image}',[ProductManager::class,'destroyImages'])->name('Image.delete');


    Route::get('customer',[UserManager::class,'customerProf'])->name('Customer.profile');
    Route::get('customer/{user}',[UserManager::class,'customerDetail'])->name('Customer.detail');
});

//Auth-admin

//Home
Route::prefix('home')->group(function(){
    Route::get('/landingPage',[HomeController::class,'home'])->name('home');
    Route::get('/categories',[HomeController::class,'index'])->name('category');
    Route::get('/categories/{Category}',[HomeController::class,'categories'])->name('categories_products');
    Route::get('/product/newest',[HomeController::class,'newProduct'])->name('categories_products_new');
    Route::get('/product/sale',[HomeController::class,'saleProduct'])->name('categories_products_sale');
    //search product


    Route::get('/product/{product}',[HomeController::class,'product'])->name('productDetail');
    Route::get('/favorite/{product}',[HomeController::class,'favorite'])->name('product.favorite');
    Route::get('/product_banner',[HomeController::class,'product_banner']);

    // Đặt hàng (order)
    Route::prefix('order')->middleware('auth')->group(function(){

        // giỏ hàng (cart)
        Route::prefix('cart')->middleware('auth')->group(function(){
            Route::get('',[CartController::class,'index'])->name('cart.index');
            Route::get('add/{product}',[CartController::class,'add'])->name('cart.add');
            Route::get('update/{product}',[CartController::class,'update'])->name('cart.update');
            Route::get('delete/{product}',[CartController::class,'delete'])->name('cart.delete');
            Route::get('delete-all',[CartController::class,'deleteAll'])->name('cart.clear');
        });
        
        // Thanh toán (checkout)
        Route::prefix('checkout')->middleware('auth')->group(function(){
            Route::get('',[OrderController::class,'checkout'])->name('order.checkout');
            Route::post('',[OrderController::class,'checkoutPost'])->name('order.checkoutPost');
            //Xác nhận đơn hàng
            Route::get('verify/{token}',[OrderController::class,'verifyOrder'])->name('order.verify');
            Route::get('checkout-successful',[OrderController::class,'checkoutSuccess'])->name('order.checkoutSuccess');
            Route::get('checkout-history',[OrderController::class,'checkoutHistory'])->name('order.checkoutHistory');
            Route::get('checkout-history/{Order}',[OrderController::class,'checkoutHistoryDetail'])->name('order.checkoutHistoryDetail');
        });
        
    });
        
});

//User
Route::prefix('dashboard')->group(function(){
    
    //truy cập dưới dạng User
    route::middleware('auth')->prefix('user')->group(function(){

        //Đổi mật khẩu
        Route::get('change-password',[AuthManager::class,'changePass'])->name('changePass');
        Route::post('change-password',[AuthManager::class,'check_changePass'])->name('checkPass');
        
        //Trang hiện,cập nhật thông tin người dùng
        Route::get('profile',[UserController::class,'UserProfile'])->name('User.Profile');
        Route::get('profile/information',[UserController::class,'add'])->name('User.Add');
        Route::post('profile/information',[UserController::class,'store'])->name('User.Store');

        Route::get('favorite',[AuthManager::class,'favorited'])->name('favorited');

        //Nhận xét sản phẩm
        Route::get('ratings',[UserController::class,'review']);
        Route::post('ratings',[UserController::class,'userReview'])->name('User.review');
    });

    //Đăng kí tài khoản người dùng
    Route::get('login',[AuthManager::class,'login'])->name('login');
    Route::post('login',[AuthManager::class,'loginPost'])->name('loginPost');
    
    Route::get('registration',[AuthManager::class,'registration'])->name('registration');
    Route::post('registration',[AuthManager::class,'registrationPost'])->name('registrationPost');
    Route::get('verify-account/{email}',[AuthManager::class,'verify'])->name('verify');
    Route::get('registration/verify',[AuthManager::class,'registrationPost'])->name('redirect-verify');
    
    Route::get('logout',[AuthManager::class,'logout'])->name('logout');

    //quên & reset mật khẩu    
    Route::get('forgot-password',[AuthManager::class,'forgotPass'])->name('forgotPass');
    Route::post('forgot-password',[AuthManager::class,'check_forgotPass'])->name('checkforgotPass');
    Route::get('reset-password/{token}',[AuthManager::class,'resetPass'])->name('resetPass');
    Route::post('reset-password/{token}',[AuthManager::class,'check_resetPass'])->name('checkresetPass');
    
});



