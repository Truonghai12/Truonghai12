@extends('Auth.layout')

@section('title')
    {{ 'xác nhận' }}
@endsection

@section('content')
<section class="vh-100 bg-image"
  style="background-image: url('https://images3.alphacoders.com/131/1313381.png');">
  <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">

        <div class="col-12 col-md-9 col-lg-7 col-xl-6">        
                {{-- lỗi hiển thông báo "flash" --}}
                <div class="card-body pt-5">
                    <div class="alert alert-primary">
                      <strong>Tạo tài khoản thành công</strong>, vui lòng xác nhận email để đăng nhập
                    </div>
                </div>
              

      </div>
    </div>
  </div>
</section>

@endsection
