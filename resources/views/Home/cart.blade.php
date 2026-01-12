@extends('Home.layout')

@section('content1')

<section class="h-100 h-custom" >
  <div class="container pb-5 h-100" >

    <div class="row py-5">
      <div class="col-xs-12 col-md-8 offset-md-2 block">
        <div class="wrapper-progressBar">
          <ul class="progressBar">
            <li class="active" >Kiểm tra giỏ hàng</li>
            <li>Chọn thanh toán</li>
            <li>Hoàn tất</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row d-flex justify-content-center align-items-center h-100" >
      <div class="col" >
        <div class="card">
          <div class="card-body p-4 rounded-4"  style="background-color: #ebebeb;">

            <div class="row">

              <div class="col-lg-7">
                <h5 class="mb-3"><a href="{{ route('home') }}" class="text-body"><i
                      class="fas fa-long-arrow-alt-left me-2"></i>Tiếp tục mua hàng</a></h5>
                <hr>

                <div class="d-flex justify-content-between align-items-center mb-4">
                  <div>
                    <p class="mb-1"><strong>Giỏ hàng</strong></p>
                    <p class="mb-0">Bạn có  {{ $totalQuantity }} sản phẩm trong giỏ hàng</p>
                  </div>
                  <div>
                    <p class="mb-0"><span class="text-muted">Sort by:</span> <a href="#!"
                        class="text-body">price <i class="fas fa-angle-down mt-1"></i></a></p>
                  </div>
                </div>

                {{-- @if ($carts) --}}
                    @foreach ($carts as $cart)

                    <div class="card mb-3">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <div class="d-flex flex-row align-items-center">
                        <div>
                          <a href="{{ route('productDetail',$cart->product_id) }}">
                            <img
                              src="{{ Storage::url($cart->product->image) }}"
                              class="img-fluid rounded-3" alt="Shopping item" style="width: 65px;">
                          </a>
                          
                        </div>
                        <div class="ms-3">
                          <h5>{{ $cart->product->name ?? '' }}</h5>
                          <p class="small mb-0">{{ $cart->product->status ?? '' }}</p>
                        </div>
                      </div>
                      <div class="d-flex flex-row align-items-center">
                        <div style="width: 50px;">
                          <h5 class="fw-normal mb-0 me-2">{{ $cart->quantity }}</h5>
                        </div>
                        @if ($cart->product->sale_price)
                          <div class="d-flex align-items-center" style="width: 160px;">
                            <h5 class="mb-0 me-2">{{ number_format($cart->product->sale_price,0,',','.') ?? '' }}đ</h5>
                            <p class="text-primary" style="font-size:13px">-{{ round(abs(($cart->product->price- $cart->product->sale_price) / $cart->product->price * 100)) ?? '' }}%</p>
                          </div> 
                          @else
                          <div style="width: 150px;">
                            <h5 class="mb-0 me-2">{{ number_format($cart->product->price,0,',','.') ?? '' }}đ</h5>
                          </div> 
                        @endif
                        
                        <a href="{{ route('cart.delete',$cart->product_id) }}" onclick=" return confirm('Bạn có chắc muốn xóa sản phẩm {{ $cart->product->name }} ra khỏi giỏ hàng')" data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="bottom" title="Xóa {{ $cart->product->name }} khỏi giỏ hàng" style="color: #989898;"><i class="fas fa-trash-alt"></i></a>
                      </div>
                    </div>
                  </div>
                </div>
                @endforeach

                {{-- @else

                Chưa có gì
              
              @endif --}}
                
                

              </div>
              <div class="col-lg-5">

                <div class="card bg-primary text-white rounded-3">
                  <div class="card-body rounded-3" style="background-color: rgb(52, 52, 52)">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                      <h5 class="mb-0">Card details</h5>
                      <img src="https://mdbcdn.b-cdn.net/img/Photos/Avatars/avatar-6.webp"
                        class="img-fluid rounded-3" style="width: 45px;" alt="Avatar">
                    </div>

                    <p class="small mb-2">Card type</p>
                    <a href="#!" type="submit" class="text-white"><i
                        class="fab fa-cc-mastercard fa-2x me-2"></i></a>
                    <a href="#!" type="submit" class="text-white"><i
                        class="fab fa-cc-visa fa-2x me-2"></i></a>
                    <a href="#!" type="submit" class="text-white"><i
                        class="fab fa-cc-amex fa-2x me-2"></i></a>
                    <a href="#!" type="submit" class="text-white"><i class="fab fa-cc-paypal fa-2x"></i></a>

                    <form class="mt-4">
                      <div class="form-outline form-white mb-4">
                        <input type="text" id="typeName" class="form-control form-control-lg" siez="17"
                          placeholder="Cardholder's Name" />
                        <label class="form-label" for="typeName">Cardholder's Name</label>
                      </div>

                      <div class="form-outline form-white mb-4">
                        <input type="text" id="typeText" class="form-control form-control-lg" siez="17"
                          placeholder="1234 5678 9012 3457" minlength="19" maxlength="19" />
                        <label class="form-label" for="typeText">Card Number</label>
                      </div>

                      <div class="row mb-4">
                        <div class="col-md-6">
                          <div class="form-outline form-white">
                            <input type="text" id="typeExp" class="form-control form-control-lg"
                              placeholder="MM/YYYY" size="7" id="exp" minlength="7" maxlength="7" />
                            <label class="form-label" for="typeExp">Expiration</label>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="form-outline form-white">
                            <input type="password" id="typeText" class="form-control form-control-lg"
                              placeholder="&#9679;&#9679;&#9679;" size="1" minlength="3" maxlength="3" />
                            <label class="form-label" for="typeText">Cvv</label>
                          </div>
                        </div>
                      </div>

                    </form>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                      <p class="mb-2">Tổng giá</p>
                      <p class="mb-2">{{ number_format($totalPrice,0,',','.') }} đ</p>
                    </div>

                    <div class="d-flex justify-content-between">
                      <p class="mb-2">Tiền ship</p>
                      <p class="mb-2">Free</p>
                    </div>

                    <div class="d-flex justify-content-between mb-4">
                      <p class="mb-2">Tổng tất cả</p>
                      <p class="mb-2">{{ number_format($totalPrice,0,',','.') }} đ</p>
                    </div>
                    @if (count($carts) === 0)
                    <a href="#" data-mdb-tooltip-init title="Bạn chưa có sản phẩm trong giỏ">
                       <button  class="btn btn-info btn-block btn-lg" data-mdb-ripple-init disabled>
                          <div class="d-flex justify-content-between">
                            <span>{{ number_format($totalPrice,0,',','.') }} VNĐ</span>                      
                            <span>Đặt hàng<i class="fas fa-long-arrow-alt-right ms-2"></i></span>                        
                          </div>
                        </button>
                    </a>
                     
                    @else            
                      <a href="{{ route('order.checkout') }}" type="button" class="btn btn-info btn-block btn-lg">
                        <div class="d-flex justify-content-between">
                          <span>{{ number_format($totalPrice,0,',','.') }} VNĐ</span>                      
                          <span>Đặt hàng<i class="fas fa-long-arrow-alt-right ms-2"></i></span>                        
                        </div>
                      </a>
                    @endif
                      
                  </div>
                </div>

              </div>

            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
  
  </style>
</section>

@endsection