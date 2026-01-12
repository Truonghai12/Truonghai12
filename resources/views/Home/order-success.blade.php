@extends('Home.layout')

@section('content1')


<section class="h-100 h-custom" >
  <div class="container pb-5 h-100" style="max-width: 1320px" >

    <div class="row py-5">
      <div class="col-xs-12 col-md-8 offset-md-2 block">
        <div class="wrapper-progressBar">
          <ul class="progressBar">
            <li  data-mdb-tooltip-init title="Đã xong" class="active" >Kiểm tra giỏ hàng</li>
            <li  data-mdb-tooltip-init title="Đã xong" class="active">Chọn thanh toán</li>
            <li  data-mdb-tooltip-init title="Đã xong" class="active">Hoàn tất</li>
          </ul>
        </div>
      </div>
    </div>

    <main>
      <div class="container py-4 ">
        <div class="row">
          <div class="col-12">
              <div class="m-5 py-4 d-flex align-items-center justify-content-center" style="height:200px">
              <div class="text-center">
                <i class="fas fa-clipboard-check fa-4x mb-4"></i>
                <h5><i class="me-2 fas fa-heart fa-sm"></i>Thank You <i class="ms-1 fas fa-heart fa-sm"></i></h5>
                <p>Đơn hàng của bạn đã được xử lí. Vui lòng kiểm tra email để xác nhận đơn hàng</p>
                <a href="{{ route('home') }}"> <button type="button" class="btn btn-dark btn-rounded mt-2" data-mdb-ripple-init="">Quay về trang chủ</button></a>
              </div>
            </div>
          </div>
        </div>
      </div>

    </main>

  </div>

</section>

@endsection