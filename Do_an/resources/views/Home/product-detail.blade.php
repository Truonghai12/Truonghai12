@extends('Home.layout')

@section('content1')
<div class="  bg-image hover-overlay ripple">
  <img src="{{ asset('/storage/image/cropped-2163-490-1313376.png') }}" class="img-fluid h-50" />
</div>

<div class="container py-5">
  <div class="row">
      <div class="col-lg-6 ">
          {{-- <img src="https://wallpapercave.com/wp/hQuSTGC.jpg" class=" img-fluid rounded" >
          <div class="similar-products mt-3 d-flex flex-row">
            <div class="card border p-1"> <img width="222px" height="100" src="{{ asset('storage/image/1313381.png') }}" class="img-fluid rounded" alt="..."></div>
            <div class="card border p-1"> <img width="222px" height="100" src="{{ asset('storage/image/1313381.png') }}" class="img-fluid rounded" alt="..."></div>
            <div class="card border p-1"> <img width="222px" height="100" src="{{ asset('storage/image/1313381.png') }}" class="img-fluid rounded" alt="..."></div>
            <div class="card border p-1"> <img width="222px" height="100" src="{{ asset('storage/image/1313381.png') }}" class="img-fluid rounded" alt="..."></div>

        </div> --}}

        <section style="background-color:white">
          <div class="container">
              <div class="carousel">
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
        <div class="mt-2 mb-3 ps-3">
          <div href="">
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>
            <i class="fas fa-star text-warning"></i>                                     
          </div>        
          (123)   
  
        </div>
        <p class="mb-3 ps-3"> 
          <span class="me-2" style="font-size: 24px"><strong>{{ number_format($product->price,0,',',',') }} đ</strong></span>
          <del class="me-2 text-secondary" style="font-size: 18px">{{  number_format($product->sale_price,0,',',',') }} đ</del>
          <label for=""> Miễn phí vận chuyển</label>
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
        <div class="ps-3">
          <a href="{{ route('cart.add',$product->id) }}"  class="btn btn-outline-dark  btn-rounded" data-mdb-ripple-init  data-mdb-ripple-color="dark" type="button">
            
            <i class="fas fa-cart-plus fa-lg me-1"></i>
            Thêm vào giỏ
          </a>

          @auth
          @if ($product->favorite)
           <a data-mdb-tooltip-init title="Bỏ thích sản phẩm" href="{{ route('product.favorite',$product->id) }}" class="btn btn-outline-success m-1 btn btn-rounded">
            <i class="fas fa-circle-check fa-lg"></i>
          </a>
            @else             
          
          <a data-mdb-tooltip-init title="Thích sản phẩm" href="{{ route('product.favorite',$product->id) }}" class="btn btn-outline-danger m-1 btn btn-rounded">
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
              type="button" role="tab" aria-controls="description" aria-selected="true">Description</button>
      </li>
      <li class="nav-item" role="presentation">
          <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button"
              role="tab" aria-controls="specs" aria-selected="false">Specifications</button>
      </li>
      <li class="nav-item" role="presentation">
          <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button"
              role="tab" aria-controls="reviews" aria-selected="false">Reviews</button>
      </li>
  </ul>
  <div class="tab-content container" id="productTabContent">
      <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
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
        <div class="py-4">
          <h4>Thêm đánh giá</h4>
          @auth
          @if ($user->order->every(function ($order) { return $order->status == 1; }))
               <div class="d-flex align-items-center">
            <i class="fas fa-user fa-3x me-3 mb-sm-3 "></i>
            <form class="text-form-footer ml-3" action="" method="">
              <div class="my-3">
                {{-- Nhập rating sao --}}
                <div class="starrr" data-numstars='5' data-connected-input='rating'></div>
                <button title="bỏ đánh giá sao" class="delete-button btn btn-danger rounded-8 btn-sm mb-2 ms-1"><i class="fas fa-minus fa-sm"></i></button>
                <input type='hidden' name='rating' value='0' class="form-control" />


              </div>   
              <div class="form-outline mt-3" data-mdb-input-init>
                <textarea class="form-control" id="textAreaExample" rows="4" style="width: 900px;"></textarea>
                <label class="form-label" for="textAreaExample">Bình luận</label>
              </div>
            </form>
            </div>
                
            @else
              <div class="form-outline mt-3" data-mdb-input-init>
                <textarea class="form-control" id="textAreaExample" rows="4" disabled></textarea>
                <label class="form-label" for="textAreaExample">Để tham gia nhận xét sản phẩm, vui lòng đăng nhập và mua hàng</label>
              </div>  
              @endif          
            @endauth
            </div>
            <hr >

          <div class="mt-3">
            <div class="d-flex flex-column mb-3">
              <div class="p-2">
                <h5>John Doe</h5>
                <p>I loved this product! It really changed the way I work.</p>
              </div>
              <div class="p-2">
                <h5>Jane Smith</h5>
                <p>Great quality and excellent after-sales service.</p>
              </div>
              <div class="p-2">              
                <h5>Jane Smith</h5>
                <p>Great quality and excellent after-sales service.</p></div>
            </div>
          </div>
      </div>
  </div>


  <section class="container pt-5 pb-5" style="background-color: white">
    <div class="container">
      <div class="row">
        <div class="col-6">
          <h3 class="mb-3">Có thể bạn cũng thích </h3>
        </div>
        
        <div class="col-12">
          <div id="carouselExampleIndicators2" class="carousel slide" data-ride="carousel">
  
            <div class="carousel-inner">
              <div class="carousel-item active">
                <div class="row">
  
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532781914607-2031eca2f00d?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=7c625ea379640da3ef2e24f20df7ce8d">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=42b2d9ae6feb9c4ff98b9133addfb698">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532712938310-34cb3982ef74?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=3d2e8a2039c06dd26db977fe6ac6186a">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532712938310-34cb3982ef74?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=3d2e8a2039c06dd26db977fe6ac6186a">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                  
                </div>
              </div>
              
              
              <div class="carousel-item">
                <div class="row">
  
                                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532781914607-2031eca2f00d?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=7c625ea379640da3ef2e24f20df7ce8d">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=42b2d9ae6feb9c4ff98b9133addfb698">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532712938310-34cb3982ef74?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=3d2e8a2039c06dd26db977fe6ac6186a">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532712938310-34cb3982ef74?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=3d2e8a2039c06dd26db977fe6ac6186a">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
  
                </div>
              </div>
              
              
              <div class="carousel-item">
                <div class="row">
                             <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532781914607-2031eca2f00d?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=7c625ea379640da3ef2e24f20df7ce8d">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=42b2d9ae6feb9c4ff98b9133addfb698">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532712938310-34cb3982ef74?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=3d2e8a2039c06dd26db977fe6ac6186a">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3 mb-3">
                    <div class="card">
                      <img class="img-fluid" alt="100%x280" src="https://images.unsplash.com/photo-1532712938310-34cb3982ef74?ixlib=rb-0.3.5&amp;q=80&amp;fm=jpg&amp;crop=entropy&amp;cs=tinysrgb&amp;w=1080&amp;fit=max&amp;ixid=eyJhcHBfaWQiOjMyMDc0fQ&amp;s=3d2e8a2039c06dd26db977fe6ac6186a">
                      <div class="card-body">
                        <h4 class="card-title">Special title treatment</h4>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
  
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              
            </div>
          </div>
        </div>
        <div class="col-12 text-right">
          <a class="btn btn-primary mb-3 mr-1" href="#carouselExampleIndicators2" role="button" data-slide="prev">
            <i class="fa fa-arrow-left"></i>
          </a>
          <a class="btn btn-primary mb-3 " href="#carouselExampleIndicators2" role="button" data-slide="next">
            <i class="fa fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </section>


  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script src="{{ asset('js/rating.js') }}"></script>   
  <script src="{{ asset('js/user.js') }}"></script>
  <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/font-a wesome/4.7.0/css/font-awesome.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js"></script>
  <script type="text/javascript" src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.0/js/bootstrap.min.js"></script>

  <script>
    $('.delete-button').click(function() {

  $('.starrr').starrr('setRating', 0); 
  $('input[name="rating"]').val(0);
});
  </script>

  <style>
    .far fa-star fa-lg{
      cursor: pointer;
    }


    span {
      font-size: 0; /* trick to remove inline-element's margin */
    }

    .starrr { display: inline-block; }

    .starrr i {
      font-size: 24px;
      cursor: pointer;
      color: #ffd119;
      margin-left: 3.5px 
    }
  </style>
@endsection
