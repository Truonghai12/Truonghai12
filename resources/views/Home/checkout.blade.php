@extends('Home.layout')

@section('content1')


<section class="h-100 h-custom" >
  <div class="container pb-5 h-100" style="max-width: 1340px" >

    <div class="row py-5">
      <div class="col-xs-12 col-md-8 offset-md-2 block">
        <div class="wrapper-progressBar">
          <ul class="progressBar">
            <li  data-mdb-tooltip-init title="Đã xong" class="active" >Kiểm tra giỏ hàng</li>
            <li class="active">Chọn thanh toán</li>
            <li>Hoàn tất</li>
          </ul>
        </div>
      </div>
    </div>

    <main>
  
      <div class="row g-5 mt-2">
        @if ($errors->any())
          @foreach ($errors->all() as $error)
            <div class="alert alert-danger">{{ $error }}</div>
          @endforeach
        @endif
       
        <div class="col-md-5 col-lg-4 order-md-last">
          <h4 class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-primary">Tổng quan</span>
            <span class="badge bg-primary rounded-pill">{{ $totalQuantity }}</span>
          </h4>
          <ul class="list-group mb-3 ps-1">
            @foreach ($carts as $cart)
            <li class="list-group-item d-flex justify-content-between lh-sm ps-3">
              <div class="d-flex align-items-center me-2"> <img
                src="{{ Storage::url($cart->product->image) }}"
                class="img-fluid rounded-3" alt="Shopping item" style="width: 39px;"></div>
              <div>
                <a href="{{ route('productDetail',$cart->product_id) }}" class="nav-link">
                  <h6 class="my-0">{{ $cart->product->name }}</h6>
                </a>
                
                <small class="text-muted">Số lượng: {{ $cart->quantity }}</small>
              </div>
              <div class="ms-auto d-flex align-items-center">
                 @if ($cart->product->sale_price)
                <span class="text-muted">{{ number_format($cart->product->sale_price,0,',','.') }} đ</span> 
              @else
                <span class="text-muted">{{ number_format($cart->product->price,0,',','.') }} đ</span> 
              @endif
              </div>
             
              
            </li>
            @endforeach
           
           
            <li class="list-group-item d-flex justify-content-between">
              <span>Tổng giá (VND)</span> 
              <strong>{{ number_format($totalPrice,0,',','.') }} đ</strong>
            </li>
          </ul>

          <div class="d-flex flex-column mb-3">
            <button type="submit" class="btn btn-dark btn-rounded " data-mdb-ripple-init>Thanh toán</button>
            <a href="{{ route('cart.index') }}" type="button" class="btn btn-outline-dark btn-rounded mt-3 " data-mdb-ripple-init  data-mdb-ripple-color="dark">Quay lại</a>
          </div>

        </div>
        <div class="col-md-7 col-lg-8">
          <h4 class="mb-3">Thanh toán</h4>

            <form class="needs-validation" action="{{ route('order.checkoutPost') }}" method="POST" novalidate>
              @csrf
              <div class="row g-3">
                <div class="col-sm-6">
                  <label for="firstName" class="form-label">Tên đầu</label>
                  <input type="text" name="first_name" class="form-control" id="firstName" placeholder="" value="{{ $user->userDetail->first_name ?? '' }}" required>
                  <div class="invalid-feedback">
                    Valid first name is required.
                  </div>
                </div>
    
                <div class="col-sm-6">
                  <label for="lastName" class="form-label">Tên họ</label>
                  <input type="text" name="last_name" class="form-control" id="lastName" placeholder="" value="{{ $user->userDetail->last_name ?? '' }}" required>
                  <div class="invalid-feedback">
                    Valid last name is required.
                  </div>
                </div>
    
                <div class="col-12">
                  <label for="username" class="form-label">Username</label>
                  <div class="input-group has-validation">
                    <span class="input-group-text">@</span>
                    <input type="text" value="{{ $user->username }}" class="form-control" id="username" placeholder="Username" required>
                  <div class="invalid-feedback">
                      Your username is required.
                    </div>
                  </div>
                </div>
    
                <div class="col-12">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" name="email" value="{{ $user->email }}" class="form-control" id="email" placeholder="you@example.com">
                  <div class="invalid-feedback">
                    Please enter a valid email address for shipping updates.
                  </div>
                </div>
    
                <div class="col-12">
                  <label for="address" class="form-label">Địa chỉ</label>
                  <input type="text" name="address" value="{{ $user->userDetail->address ?? '' }}" class="form-control" id="address" placeholder="1234 Main St" required>
                  <div class="invalid-feedback">
                    Please enter your shipping address.
                  </div>
                </div>
    
                <div class="col-12">
                  <label for="address2" class="form-label">Số điện thoại <span class="text-muted"></span></label>
                  <input type="text" name="phone" value="{{ $user->userDetail->phone ?? '' }}" class="form-control" id="address2" placeholder="Apartment or suite">
                </div>
    
                <div class="col-md-5">
                  <label for="country" class="form-label">Country</label>
                  <select class="form-select" id="country" required>
                    <option value="">Choose...</option>
                    <option>United States</option>
                  </select>
                  <div class="invalid-feedback">
                    Please select a valid country.
                  </div>
                </div>
    
                <div class="col-md-4">
                  <label for="state" class="form-label">State</label>
                  <select class="form-select" id="state" required>
                    <option value="">Choose...</option>
                    <option>California</option>
                  </select>
                  <div class="invalid-feedback">
                    Please provide a valid state.
                  </div>
                </div>
    
                <div class="col-md-3">
                  <label for="zip" class="form-label">Zip</label>
                  <input type="text" class="form-control" id="zip" placeholder="" required>
                  <div class="invalid-feedback">
                    Zip code required.
                  </div>
                </div>
              </div>
    
              <hr class="my-4">
    
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="same-address">
                <label class="form-check-label" for="same-address">Shipping address is the same as my billing address</label>
              </div>
    
              <div class="form-check">
                <input type="checkbox" class="form-check-input" id="save-info">
                <label class="form-check-label" for="save-info">Save this information for next time</label>
              </div>
    
              <hr class="my-4">
    
              <h4 class="mb-3">Phương thức thanh toán</h4>
    
              <div class="my-3">
                <div class="form-check">
                  <input id="shipping" name="payment_method" value="0" type="radio" class="form-check-input" checked required>
                  <label class="form-check-label">Giao hàng trực tiếp</label>
                </div>
                <div class="form-check">
                  <input id="credit_card" name="payment_method" value="1" type="radio" class="form-check-input" required>
                  <label class="form-check-label" >Thẻ tín dụng</label>
                </div>
              </div>
    
              <div id="paymentForm" style="display:none" class="row gy-3">
                <div class="col-md-6">
                  <label for="cc-name" class="form-label">Name on card</label>
                  <input type="text" value="{{ $user->UserPayment->card_name ?? '' }}" class="form-control" id="cc-name" placeholder="" required>
                  <small class="text-muted">Tên nhập phải viết hoa, không dấu</small>
                  <div class="invalid-feedback">
                    Name on card is required
                  </div>
                </div>
    
                <div class="col-md-6">
                  <label for="cc-number" class="form-label">Credit card number</label>
                  <input type="text" value="{{ $user->UserPayment->card_number ?? '' }}" class="form-control" id="cc-number" placeholder="" required>
                  <div class="invalid-feedback">
                    Credit card number is required
                  </div>
                </div>
    
                <div class="col-md-3">
                  <label for="cc-expiration" class="form-label">Expiration</label>
                  <input type="text" value="{{ $user->UserPayment->expire_date ?? '' }}" class="form-control" id="cc-expiration" placeholder="" required>
                  <div class="invalid-feedback">
                    Expiration date required
                  </div>
                </div>
    
                <div class="col-md-3">
                  <label for="cc-cvv" class="form-label">CVV</label>
                  <input type="text" value="{{ $user->UserPayment->cvv_code ?? '' }}" class="form-control" id="cc-cvv" placeholder="" required>
                  <div class="invalid-feedback">
                    Security code required
                  </div>
                </div>
              </div>
    
              <hr class="my-4">
    
              <button class="w-100 btn btn-primary btn-lg" type="submit">Thanh toán</button>
            </form>
        </div>
      </div>
    </main>

  </div>

  <script>

      // INPUT 

  document.getElementById('cc-number').addEventListener('input', function (e) {
    var target = e.target,
        position = target.selectionEnd,
        length = target.value.length;
    
    // Chỉ nhập trường số
    target.value = target.value.replace(/\D/g, '');
    
    // mỗi lần viết 4 số cách ra 1 khoảng
    target.value = target.value.replace(/(\d{4}(?=\d))/g, '$1 ');

    // giới hạn 16 số
    target.value = target.value.slice(0,19);
    // ngăn con trỏ chuột nhảy vào đoạn khoản trắng
    target.selectionEnd = Math.max(position - (length - target.value.length), 0); 
  });

  document.getElementById('cc-name').addEventListener('input', function (e) {
    var target = e.target;
    
    // Đổi mọi giá trị nhập thành in hoa
    target.value = target.value.toUpperCase();
  });

  document.getElementById('cc-cvv').addEventListener('input', function (e) {
    var target = e.target;
    
    // giới hạn 3 số
    target.value = target.value.slice(0,3);
  });

  document.getElementById('cc-expiration').addEventListener('input', function (e) {
  var target = e.target, position = target.selectionEnd, length = target.value.length;
  
  // Remove all non-digits
  target.value = target.value.replace(/\D/g, '');
  
  // Limit to 4 digits
  target.value = target.value.slice(0, 4);
  
  // Add a dash after the first two digits (but not at the end)
  target.value = target.value.replace(/(\d{2}(?=\d))/g, '$1/');
  
  // Prevent the cursor from jumping to the end in most browsers
  target.selectionEnd = Math.max(position - (length - target.value.length), 0);
});


  </script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
  $(document).ready(function(){
    $("#credit_card").click(function(){
      $("#paymentForm").show();
    });
  });
  </script>
</section>

@endsection