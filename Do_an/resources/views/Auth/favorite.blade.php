@extends('Home.layout')

@section('content1')
<body>
  <section class="mb-3 border d-flex align-items-center justify-content-center" style="background-color:#f2f2f2; width:100%; height: 240px" >
    <div class="text-center">
      <h1 class="display-6 "><strong>Sản phẩm yêu thích</strong></h1>
      <p>Lưu danh sách sản phẩm yêu thích để nhận trước các thông tin ưu đãi
      </p>
    </div>
  </section>
      
<section class="pt-3 pb-3" >
  <div class="container py-4 ">
    
    <div class="row mt-5 py-5">
    <div class="col-12">

      @if ($favorites->isEmpty())
      <div class="m-5 py-4 d-flex align-items-center justify-content-center" style="height:380px">
            <div class="text-center">
              <i class="fas fa-face-flushed fa-3x mb-3"></i>
              <h5>Bạn hiện không có sản phẩm yêu thích</h5>
              <a href="{{ route('home') }}"> <button type="button" class="btn btn-dark btn-rounded mt-2" data-mdb-ripple-init>Thêm vào giỏ</button></a>
            </div>
          </div>
      @else
             @foreach ($favorites as $fav) 
          <div  class="square border rounded-9 d-block d-flex align-items-center pt-5 pb-5 pe-2 mb-4" style="width:100%; ">

              <div class="col-2 flex-fill text-center">
                <img width="164px" height="164px" src="{{ Storage::url("{$fav->product->image}") }}" alt="">
              </div>

              <div class="ms-5 col-4 flex-fill " >
                <h3><h3>{{ $fav->product ? $fav->product->name : 'Chưa có sản phẩm' }}</h3></h3>  
                <br>            
                <p class="mb-0 "><strong>Giá khuyến mại: <span class="text-success" style="font-size: 18px">{{ $fav->product ? $fav->product->sale_price : 'Không có' }}</span> đ</strong></p>
                <p class="mb-0"> <strong>Giá gốc: <span class="text-secondary"><small><del>{{ $fav->product ? $fav->product->price : 'Không có' }}</del></small></span> đ</p></strong>
                <p class="mb-0"> <strong>Mục đích: {{ $fav->product ? $fav->product->purpose : 'Không có' }}</strong>
              </div>

              <div class="col-3 flex-fill">Ngày thích
                 <span class="badge badge-success rounded-pill d-inline">{{ $fav->created_at->format('d/m/Y') }}</span>
              </div>

              <div class="col-2 flex-fill">
                <div class="d-flex flex-column mb-3">
                  <a href="{{ route('cart.add',$fav->product->id) }}" type="button" class="btn btn-dark btn-rounded me-3" data-mdb-ripple-init>Thêm vào giỏ</a>  
                  <a href="{{ route('productDetail',$fav->product_id) }}" type="button" class="btn btn-outline-dark btn-rounded mt-2 me-3" data-mdb-ripple-init  data-mdb-ripple-color="dark">Xem thêm</a>
                  <a onclick="return confirm('Bạn có chắc bỏ thích sản phẩm?')" data-mdb-tooltip-init title="Bỏ thích sản phẩm" href="{{ route('product.favorite',$fav->product_id) }}" class="btn btn-outline-danger mt-2 btn btn-rounded me-3">
                    <i class="fas fa-heart-crack fa-lg me-1"></i>
                   <span>Bỏ thích</span>
                 </a>
                </div>

              </div>

          </div>
        @endforeach
      @endif
     

    </div>
  </div>
  </div>
  
  
</section>

       
</body>
@endsection