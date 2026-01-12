@extends('Auth.layout')

@section('title')
    {{ 'Đăng kí' }}
@endsection

@section('content')
<section class="vh-100 bg-image"
  style="background-image: url('https://images3.alphacoders.com/131/1313381.png');">
  <div class="mask d-flex align-items-center h-100 gradient-custom-3">
    <div class="container h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6" >
          <div class="card" style="border-radius: 20px;backdrop-filter: blur(8px);
          background-color: rgba(254, 194, 150, 0.5);">
             <form action="{{ route('registrationPost') }}" method="POST" class="card-body p-5 text-dark">
                  @csrf

                  @if (session('success'))
                      <div class="alert alert-success">{{ session('success') }}</div>
                  @endif


                  @if (Session::has('error'))
                      <div class="alert alert-danger">{{ session::get('error') }}</div>
                  @endif

                  <h2 class="text-uppercase text-center mb-5" >Đăng kí</h2>

                  <div class=" mb-4">
                    <div data-mdb-input-init class="form-outline ">
                      <input type="text" value="{{ old('username') }}" name="username" class="form-control form-control-lg text-primary" />
                      <label class="form-label text-dark">Username</label>
                      
                    </div>
                      @error('username')
                      <div id="textExample1" class="form-text">
                        <div style="color: red; font-display: italic"> *{{ $message }}</div>
                      </div>
                      
                    @enderror
                  </div>
                
                  
                  <!-- Password input -->
                  <div class="mb-4">
                      <div data-mdb-input-init class="form-outline">
                        <input type="email" value="{{ old('email') }}" name="email" class="form-control form-control-lg" />
                        <label class="form-label text-dark">Email</label>
                      </div>
                    @error('email')
                          <div id="textExample1" class="form-text">
                            <div style="color: red; font-display: italic"> *{{ $message }}</div>
                          </div>
                        @enderror
                              
                  </div>
                
                  <div class="mb-4">
                    <div data-mdb-input-init class="form-outline">
                      <input type="password" name="password" class="form-control form-control-lg" />
                      <label class="form-label text-dark">Mật khẩu</label>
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
                    <label class="form-label text-dark">Nhập lại mật khẩu</label>
                  </div>
                  @error('password_confirmation')
                        <div id="textExample1" class="form-text">
                          <div style="color: red; font-display: italic"> *{{ $message }}</div>
                        </div>
                      @enderror
                          <br>
                </div>
                    <!-- Submit button -->
                <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-lg btn-block text-dark">Tạo tài khoản </button>

                <p class="text-center text-dark mt-3 mb-0">Đã có tài khoản? <a href="{{ route('login') }}"
                  class="fw-bold"><u>Đăng nhập tại đây</u></a></p>
                  <br>
                <div class="text-center">
                  <p>hoặc đăng kí bằng:</p>
                  <a
                  data-mdb-ripple-init
                    class="btn text-white btn-floating m-1"
                    style="background-color: #3b5998;"
                    href="#!"
                    role="button"
                    ><i class="fab fa-facebook-f"></i
                  ></a>
            
                  <!-- discord -->
                  <a
                  data-mdb-ripple-init
                  class="btn text-white btn-floating m-1"
                  style="background-color: #333333;"
                  href="#!"
                  role="button"
                  ><i class="fab fa-github"></i
                ></a>
            
                  <!-- Google -->
                  <a
                    data-mdb-ripple-init
                    class="btn text-white btn-floating m-1"
                    style="background-color: #dd4b39;"
                    href="#!"
                    role="button"
                    ><i class="fab fa-google"></i
                  ></a>
            
               </div>
             </form>
            </div>
            
             
            
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



@endsection