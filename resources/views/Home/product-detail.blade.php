@extends('Home.layout')

@section('content1')
<section class="mb-3 border d-flex align-items-center justify-content-center mt-0" style="background-color:#f2f2f2; width:100%; height: 300px" >
    <div class="text-center">
      <h1 class="display-6 "><strong>Chi tiết sản phẩm</strong></h1>
      <div class="mt-4 d-flex align-items-center justify-content-center" style="height: 36px">
        <span><a href="{{ route('home') }}" style="color: #27B6D4">Home</a></span>
        <div class="slash ms-1 me-1"><span>/</span></div>
        <span><a href="{{ route('category') }}" style="color: #27B6D4">Sản phẩm</a></span>
        <div class="slash ms-1 me-1"><span>/</span></div>
        <span>{{ $product->name }}</span>
      </div>
    </div>
  </section>

<div class="container py-5 pb-0">
  <div class="row">
      <div class="col-lg-6 ">

        <section style="background-color:white">
          <div class="container">
              <div class="carousel__images">
                  <input type="radio" name="slides" checked="checked" id="slide-1">
                  <input type="radio" name="slides" id="slide-2">
                  <input type="radio" name="slides" id="slide-3">
                  <input type="radio" name="slides" id="slide-4">
                  <input type="radio" name="slides" id="slide-5">
                  <ul class="carousel__slides">
                      <li class="carousel__slide">
                        <img
                        src="{{ Storage::url($product->image) }}"
                        class="img-thumbnail"
                      />
                      </li>

                      @foreach ($product->productImages as $img)
                        <li class="carousel__slide">
                          <img 
                          src="{{ Storage::url("images/more/{$img->image}") }}"
                          class="img-thumbnail"
                        />
                        </li>
                      @endforeach

                  
                  </ul>    

                  <div class="similar-products mt-3 d-flex flex-row">
                    <label for="slide-1" class=" card border p-1 me-1"> <img width="222px" height="100" src="{{ Storage::url($product->image) }}" class="img-fluid rounded" alt="..."></label>

                    {{-- Lấy tối đa 4 ảnh  --}}
                  @for ($i = 0; $i < count($product->productImages); $i++)
                    <label for="slide-{{ $i + 2 }}" class="card border p-1 me-1">
                        <img width="222px" height="100" 
                            src="{{ Storage::url("images/more/{$product->productImages[$i]->image}") }}" class="img-fluid rounded" alt="...">
                    </label>
                    @if ($i >= 3)
                        @break
                    @endif
                  @endfor
                    
                    
        
                </div> 
              </div>
          </div>
      </section>
      </div>
      
      <div class="col-lg-6 ">
        <h2 class="fw-bold ps-3">{{ $product->name }}</h2>
        <p class="text-muted ps-3">Laptop</p>
        
        @if (count($ratings) == 0)
          <div class="mb-3 ps-3 d-flex align-items-center">
            <div class="star-rating me-2">
            </div>
            <span style="font-size:20px">(0)</span>
          </div>
        @else
          <div class="mb-3 ps-3 d-flex align-items-center">
            <div id="rater3" class="me-2"></div>
            <span style="font-size:20px">({{ $userReviewCount }})</span>
          </div>
        @endif

        <p class="mb-3 ps-3"> 
          <span class="me-2" style="font-size: 24px"><strong>{{ number_format($product->sale_price,0,',',',') }} đ</strong></span>
          <del class="me-2 text-secondary" style="font-size: 18px">{{ number_format($product->price,0,',',',') }} đ</del>
          <p class="ps-3"> Miễn phí vận chuyển</p>
        </p>
        
        <p class="mb-4 ps-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Atque eos corporis laudantium veritatis dolore sed similique quidem facilis itaque magni nemo, eum ex, quibusdam quis fugit iure. Necessitatibus, rerum! Quas..</p>
        <div class="d-flex gap-3 mb-4">
          <table class="table table-borderless">
            <tr>
              <th>Số lượng</th>
              <td><em>{{ $product->quantity }}</em></td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <th>Hãng</th>
              <td><em>{{ $product->category->name }}</em></td>
            </tr>
            <tr>
              <th>Vận chuyển</th>
              <td> <em>Trong nước</em></td>
            </tr>
          </table>
            
        </div>
        <hr class="mb-4 ps-3">
        <div class="ps-3 d-flex align-items-center">
          <a href="{{ route('cart.add',$product->id) }}"  class="btn btn-outline-dark  btn-rounded me-2" data-mdb-ripple-init  data-mdb-ripple-color="dark" type="button">
            
            <i class="fas fa-cart-plus fa-lg me-1"></i>
            Thêm vào giỏ
          </a>

          @auth
          @if ($product->favorite)
           <a data-mdb-tooltip-init title="Bỏ thích sản phẩm" href="{{ route('product.favorite',$product->id) }}" class="btn btn-outline-success btn-floating m-1 btn btn-rounded">
            <i class="fas fa-circle-check  fa-lg"></i>
          </a>
            @else             
          
          <a data-mdb-tooltip-init title="Thích sản phẩm" href="{{ route('product.favorite',$product->id) }}" class="btn btn-outline-danger btn-floating m-1 btn btn-rounded">
            <i class="fas fa-heart fa-lg"></i>
          </a>
          @endif
        @endauth

          

          
        </div>
    </div>
    </div>
   
  </div>
  <ul class="container nav nav-tabs mt-2" id="productTab" role="tablist">
      <li class="nav-item" role="presentation">
          <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description"
              type="button" role="tab" aria-controls="description" aria-selected="true">Mô tả</button>
      </li>
      <li class="nav-item" role="presentation">
          <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button"
              role="tab" aria-controls="specs" aria-selected="false">Link kiện</button>
      </li>
      <li class="nav-item" role="presentation">
          <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button"
              role="tab" aria-controls="reviews" aria-selected="false">Bình luận</button>
      </li>
  </ul>
  <div class="tab-content container mb-5" id="productTabContent">
      <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
        <hr >
          <p class="mt-3">
            MÔ TẢ SẢN PHẨM
            Dép 3LEN UNISEX quai ngang cao cấp siêu nhẹ, tăng chiều cao 4cm, chống trơn trượt siêu hot 2023 
            ♥ Thành phần: Cao su
                                                
            ♥ dép thời trang quai ngang không những là món phụ kiện thời trang sang trọng làm quà tặng, đi chơi, dự tiệc mà còn là vật hộ mệnh của bạn.
            
            Hãy chọn cho mình 1 màu phù hợp nhé...
            Mầu trắng luôn thể hiện sự tinh tế, trong sáng hồn nhiên.....các chàng trai cô gái lựa chọn mầu trắng thật tinh tế. mầu trắng rất nổi bật trước đám đông và rất dễ phối dồ
            
            Trong thế giới thời trang của phái đẹp đôi dép thời trang luôn chiếm một vị trí quan trọng.
            
            Từ những cô nàng bình thường nhất cho tới những ngôi sao hàng đầu, tất cả đều chia sẻ một tình yêu vĩ đại với những đôi Dép 3LEN.CI.AGA UNISEX quai ngang cao cấp siêu nhẹ, tăng chiều cao 4cm, chống trơn trượt siêu hot 2023 
            Đôi dép unisex hợp dáng người, hợp màu sắc làm tăng vẻ đẹp của trang phục bạn mặc và khẳng định ấn tượng của bạn trong mắt người đối diện.
            
          </p>
      </div>
      <div class="tab-pane fade" id="specs" role="tabpanel" aria-labelledby="specs-tab">
        <hr >
          <table class="table mt-3">
              <tr>
                <th>CPU</th>
                <td>i31215U1.2GHz</td>
              </tr>
              <tr>
                <th>RAM</th>
                <td>8 GBDDR4 2 khe (1 khe 8 GB + 1 khe rời)2666 MHz</td>
              </tr>
              <tr>
                <th>Ổ cứng</th>
                <td>Hỗ trợ khe cắm HDD SATA (nâng cấp tối đa 2 TB)256 GB SSD NVMe PCIe</td>
              </tr>
              <tr>
                <th>Màn hình</th>
                <td>15.6"Full HD (1920 x 1080) 120Hz</td>
              </tr>
              <tr>
                <th>Card màn hình</th>
                <td>Card tích hợpIntel UHD</td>
              </tr>
              <tr>
                <th>Cổng kết nối</th>
                <td>HDMI1 x USB 2.02 x USB 3.2Jack tai nghe 3.5 mm</td>
              </tr>
              <tr>
                <th>Hệ điều hành</th>
                <td>Windows 11 Home SL + Office Home & Student vĩnh viễn</td>
              </tr>
          </table>
      </div>
      <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
            <hr >

          <div class="mt-3">
            <div class="d-flex flex-column mb-3">
              @if ($product->review)
                @foreach ($userReviews as $userReview)
                <div class="d-flex align-items-center mb-3">
                  <i class="fas fa-circle-user text-secondary fa-2x"></i>
                  <div class="ml-3 ms-3">
                    <h5>{{ $userReview->user->userDetail->last_name ?? '' }} {{ $userReview->user->userDetail->first_name ?? ''}}</h5>
                    <p class="m-0">{{ $userReview->comment  }}</p>
                  </div>             
                </div>
              @endforeach   
                  @else
                  <div class="text-center mt-4">
                    <p>Chưa có bình luận</p>
                  </div>
              @endif
                      
          </div>
      </div>
      </div>
  </div>


   <div class="container pt-5 pb-5" style="background-color: white;">
    <div class="text-center pb-4">
      <h4>Các sản phẩm liên quan</h4>
    </div>
    <div class="row row-cols-1 row-cols-md-4 g-4">
      @foreach ($related_prods as $prod) 
        <div class="col ">
          <div class="card border">
            <div class="text-center" style="width=220px; height=205px">
              <a data-mdb-tooltip-init title="Xem chi tiết" href="{{ route('productDetail',$prod->id) }}" class="bg-image">
              <img src="{{ Storage::url($prod->image) }} " height="160px" width="190px" class="img-top" alt="Laptop">
            </a>
            </div>
            <div class="card-body text-center">
              <h5 class="card-title text-truncate">{{ $prod->name }}</h5>
              <p class="card-text m-0 mt-3">
                <strong>{{ number_format($prod->sale_price,0,',','.') }} đ</strong> 
              </p>
              <p class="card-text text-secondary m-0 mt-2">
                <del><small>{{ number_format($prod->price,0,',','.') }} đ</small> </del>
              </p>
            </div>
            <hr class="m-0">
              <div class="d-flex justify-content-center" >
                <a type="button" href="{{ route('cart.add',$prod->id) }}" class="btn btn-outline-light border-end rounded-0 text-secondary" style="width: 145px;" data-mdb-ripple-init data-mdb-ripple-color="dark"><strong><small>Thêm vào giỏ</small></strong> </a>

                @if ($prod->favorite) 
                    <a type="button" href="{{ route('cart.add',$prod->id) }}" class="btn btn-outline-light border-start rounded-0 text-secondary" style="width: 145px;" data-mdb-ripple-init data-mdb-ripple-color="red"><strong><small>Bỏ thích</small></strong></a>
                  @else 
                    <a type="button" href="{{ route('cart.add',$prod->id) }}" class="btn btn-outline-light border-start rounded-0 text-secondary" style="width: 145px;" data-mdb-ripple-init data-mdb-ripple-color="red"><strong><small>Yêu thích</small></strong></a>
                @endif
              </div>
          </div>
        </div>
      @endforeach
      
    </div>
    
  </div> 
  


  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/rating.js') }}"></script>   
  <script src="{{ asset('js/user.js') }}"></script>
  <script src="{{ asset('js/multi-item-carousel.js') }}"></script>
  <link rel="stylesheet" href="{{ asset('css/multi-item-carousel.css') }}">
  <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-a wesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
  <script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

  <script>
    $('.delete-button').click(function() {

      $('.starrr').starrr('setRating', 0); 
      $('input[name="rating"]').val(0);
    });

function onload(event) {
  let ratingAvg = {{ $ratingAvg }} || 0;

	 var myDataService =  {
		 rate:function(rating) {
				return {then:function (callback) {
					setTimeout(function () {
						callback((Math.random() * 5)); 
					}, 1000); 
				}
			}
		}
	}

	var starRating3 = raterJs( {
		max:5, 
		readOnly:true, 
		rating:ratingAvg, 
		starSize: 30,
		element:document.querySelector("#rater3")
	}); 

	var starRating9 = raterJs( {
		max:5, 
		readOnly:true, 
		rating: 0, 
		starSize: 30,
		element:document.querySelector("#rater9")
	}); 
 
}

window.addEventListener("load", onload, false); 


  </script>

  <style>
    {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: arial;
    }

    .star-rating {
      width: 160px;
      height: 30px;
      cursor: auto;
    }

    .star-rating label {
      padding: 10px;
      float: right;
      font-size: 44px;
      color: #eee;
    }

  </style>
@endsection
