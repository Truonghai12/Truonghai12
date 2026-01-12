@extends('Home.layout')

@section('content1')
  <section class="mb-3 border d-flex align-items-center justify-content-center" style="background-color:#f2f2f2; width:100%; height: 240px" >
    <div class="text-center">
      <h1 class="display-6 "><strong>Lịch sử mua hàng</strong></h1>
      <p>Xem các sản phẩm bạn đã mua tại đây
      </p>
    </div>
  </section>

  <section class="mb-5 me-5 mt-3 ms-4 py-4 d-flex justify-content-around"  style="" >
    <div class="row container">
      <div class="col-md-12 mb-4">
        <div class="card border border-2" >            
            <h5 class="card-header border-bottom border-2" style="background-color: #f2f2f2">Tổng quan đơn hàng</h5>
            <div class="card-body">
              <table class="table">
              <thead>
                <tr>
                  <th >Mã đơn hàng</th>
                  <td>#{{ $Order->id }}</td>
                  <th>Ngày đặt</th>
                  <td>{{ $Order->created_at->format('d-m-Y') }}</td>
                  <th>Vào lúc</th>
                  <td>{{ Carbon\Carbon::parse( $Order->created_at)->format('H:i') }}</td>
                  <th>Tình trạng</th>
                  <td>{{ $Order->status }}</td>
                </tr>
              </thead>
            </table>
            </div>
        </div>
      </div>
      <div class="col-md-12 mb-4">
        <div class="card border border-2" >            
          <h5 class="card-header border-bottom border-2" style="background-color: #f2f2f2">Chi tiết đơn hàng</h5>
          <div class="card-body">
            <table class="table align-middle mb-0 bg-white">
              <thead class="bg-light">
                <tr class="table-dark">
                  <th>Sản phẩm</th>
                  <th></th>
                  <th></th>
                  <th></th>
                  <th></th>
                </tr>
              </thead>
              <tbody>     

                @foreach ($Order->orderDetail as $orderDetail)
                  @php
                    $userReview = $reviews[$orderDetail->product_id] ?? null;
                  @endphp
                  <tr>
                    <td>
                      <div class="d-flex align-items-center">
                        <a href="{{ route('productDetail',$orderDetail->product_id) }}">
                          <img
                            src="{{ Storage::url($orderDetail->product->image) }}"
                            alt=""
                            style="width: 60px; height: 60px"
                            class=""
                            />
                        </a>
                        
                        <div class="ms-3">
                        <p class="fw-bold mb-1" style="font-size: 17px">{{ $orderDetail->product->name }}</p>
                        </div>
                      </div>
                    </td>
                    <td></td>
                    <td>
                      <p class="fw-normal mb-1 d-flex justify-content-end">{{ number_format($orderDetail->price,0,',','.') }} đ</p>
                      <p class="text-muted mb-0 d-flex justify-content-end">SL: {{ $orderDetail->quantity }}</p>
                    </td>
                    <td>
                      <h5 class="d-flex justify-content-end"><span class="badge badge-success rounded-pill d-inline ">{{ number_format($totalPricePerProduct[$orderDetail->product->name],0,',','.') }} đ</span></h5>
                      
                    </td>
                    <td>
                      <button type="button" class="btn btn-tertiary d-flex justify-content-end" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#exampleModal{{ $orderDetail->product_id }}">
                        Đánh giá
                      </button>
                      
                      <div class="modal fade" id="exampleModal{{ $orderDetail->product_id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered ">
                          <div class="modal-content d-flex justify-content-center">
                            <div class="modal-body text-center">

                              <form class="text-form-footer ml-3" action="{{ route('User.review',$orderDetail->product_id) }}" method="POST">
                                @csrf
                                <div class="my-3">
                                  <h4 class="modal-title text-truncate mb-3">{{ $orderDetail->product->name }}</h4>

                                  {{-- Nhập Review --}}
                                  <div class="d-flex flex-column align-items-center justify-content-center">
                                    
                                    <p id="ratingText"></p>
                                  <span class="star-rating star-5">
                                    <input type="radio" name="rating" value="1" {{ old('rating', $userReview->rating ?? '') == 1 ? 'checked' : '' }}><i></i>
                                    <input type="radio" name="rating" value="2" {{ old('rating', $userReview->rating ?? '') == 2 ? 'checked' : '' }}><i></i>
                                    <input type="radio" name="rating" value="3" {{ old('rating', $userReview->rating ?? '') == 3 ? 'checked' : '' }}><i></i>
                                    <input type="radio" name="rating" value="4" {{ old('rating', $userReview->rating ?? '') == 4 ? 'checked' : '' }}><i></i>
                                    <input type="radio" name="rating" value="5" {{ old('rating', $userReview->rating ?? '') == 5 ? 'checked' : '' }}><i></i>
                                  </span>
                                  </div>
                                  <input type="hidden" name="product_id" value="{{ $orderDetail->product_id }}" >
                                  
                                  <div class='starrr' id='star1'></div>
                                  <p class="m-3">Đánh giá của bạn:</p>
                                  <textarea name="comment" id="" cols="50" rows="5">{{ old('comment', $userReview->comment ?? '') }}</textarea>
                                </div>   
                                <div class="d-flex align-items-center justify-content-center">
                                  <button type="button" class="btn btn-secondary mb-3" data-mdb-ripple-init data-mdb-dismiss="modal">Hủy</button>
                                <button type="submit" class="btn btn-primary mb-3 ms-3">Lưu</button>
                                </div>      
                                                      
                              </form>

                              </div>
                            </div>
                          </div>
                        </div>
                    </td>
                  </tr>
                @endforeach
                
              </tbody>
            </table>
            <table class="table table-borderless align-middle mb-0 bg-white mt-3">
              <thead class="bg-light">
                <tr class="table-dark">
                  <th>Giá đơn hàng</th>
                  <th></th>
                </tr>
              </thead>
              <tbody> 
                <tr>
                  <td>Subtotal</td>
                  <td class="d-flex justify-content-end me-2"><strong>{{ number_format($totalPrice,0,',','.') }} đ</strong></td>  
                </tr>
                <tr>
                  <td>Phí vận chuyển</td>
                  <td class="d-flex justify-content-end me-2"><strong> Miễn phí</strong></td>  
                </tr> 
                <tr>
                  <td>Tổng tất cả</td>
                  <td class="d-flex justify-content-end me-2"><strong>{{ number_format($totalPrice,0,',','.') }} đ</strong></td>  
                </tr>              
              </tbody>
            </table>
          </div>
      </div>
      </div>
      <div class="col-sm-6">
        <div class="card">
          <h5 class="card-header border-bottom border-2" style="background-color: #f2f2f2">Thông tin người đặt</h5>
          <div class="card-body">
            <p class="card-text">{{ $user->userDetail->last_name ?? '' }} {{ $user->userDetail->first_name ?? '' }}</p>
            <p class="card-text">{{ $user->email ?? '' }}</p>
            <p class="card-text">{{ $user->userDetail->phone ?? '' }}</p>
            <p class="card-text">{{ $user->userDetail->address ?? '' }}</p>

          </div>
        </div>
      </div>
      <div class="col-sm-6">
        <div class="card">
          <h5 class="card-header border-bottom border-2" style="background-color: #f2f2f2">Thông tin người nhận</h5>
          <div class="card-body">  
            <p class="card-text">{{ $Order->last_name }} {{ $Order->first_name }}</p>
            <p class="card-text">{{ $Order->email }}</p>
            <p class="card-text">{{ $Order->phone }}</p>
            <p class="card-text">{{ $Order->address }}</p>
            
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    var radios = document.querySelectorAll('input[type=radio][name="rating"]');

  function changeHandler(event) {
      var ratingText = '';
      switch(this.value) {
          case '1':
              ratingText = 'Tệ';
              break;
          case '2': 
              ratingText = 'Khá';
              break;
          case '3':
              ratingText = 'Trung bình';
              break;
          case '4':
              ratingText = 'Tốt';
              break;
          case '5':
              ratingText = 'Xuất sắc';
              break;
      }
      document.getElementById('ratingText').innerText = ratingText;
  }

Array.prototype.forEach.call(radios, function(radio) {
   radio.addEventListener('change', changeHandler);
});

  </script>
@endsection