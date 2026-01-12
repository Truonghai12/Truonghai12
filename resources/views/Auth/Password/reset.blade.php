@extends('Auth.layout')

@section('title')
    {{ 'Đăng nhập' }}
@endsection

@section('content')
<section class="vh-100 bg-image"
  style="background-image: url('https://images7.alphacoders.com/846/846480.png');">
  <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
          <div class="card" style="border-radius: 20px;backdrop-filter: blur(8px);
          background-color: rgba(41, 41, 41, 0.7);">
            <form action="{{ route('checkresetPass',$token) }}" method="POST" class="card-body p-5 text-light">
              @csrf

              
              @if (session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
              @endif


              @if (Session::has('error'))
                  <div class="alert alert-danger">{{ session::get('error') }}</div>
               @endif

              <h2 class="text-uppercase text-center text-light" >Đặt lại mật khẩu</h2>
              <hr>
              <!-- Email input -->
              <input type="text" hidden value="{{ $token }}" name="token" class="form-control form-control-lg" />

              {{-- <div class="mb-4">
                <div data-mdb-input-init class="form-outline">
                  <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" />
                  <label class="form-label text-light">Email </label>
                </div>
              @error('email')
                    <div id="textExample1" class="form-text">
                      <div style="color: red; font-display: italic"> *{{ $message }}</div>
                    </div>
                  @enderror
                        
            </div> --}}

              <div class="mb-4">
                <div data-mdb-input-init class="form-outline">
                  <input type="password" name="password" class="form-control form-control-lg" />
                  <label class="form-label text-light">Nhập mật khẩu mới </label>
                </div>
              @error('password')
                    <div id="textExample1" class="form-text">
                      <div style="color: red; font-display: italic"> *{{ $message }}</div>
                    </div>
                  @enderror
                        
            </div>

            <div class="mb-4">
              <div data-mdb-input-init class="form-outline">
                <input type="password" name="password_confirmation" class="form-control form-control-lg" />
                <label class="form-label text-light">Xác nhận mật khẩu</label>
              </div>
              @error('password_confirmation')
                    <div id="textExample1" class="form-text">
                      <div style="color: red; font-display: italic"> *{{ $message }}</div>
                    </div>
                  @enderror
                      <br>
            </div>
            
            
            
              <!-- Submit button -->
              <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-lg btn-block">Gửi</button>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>


@endsection
