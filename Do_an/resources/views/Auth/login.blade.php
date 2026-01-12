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
            <form action="{{ route('loginPost') }}" method="POST" class="card-body p-5 text-light">
              @csrf

              @if (session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
              @endif


              @if (Session::has('error'))
                  <div class="alert alert-danger">{{ session::get('error') }}</div>
               @endif

              <h2 class="text-uppercase text-center mb-5" >Đăng nhập</h2>

              <!-- Email input -->
              <div class=" mb-4">
                <div data-mdb-input-init class="form-outline ">
                  <input type="email" value="{{ old('email') }}" name="email" class="form-control form-control-lg text-primary" />
                  <label class="form-label text-light" >Email address</label>
                  
                </div>
                  @error('email')
                  <div id="textExample1" class="form-text">
                    <div style="color: r ed; font-display: italic"> *{{ $message }}</div>
                  </div>
                  
                @enderror
              </div>
            
              
              <!-- Password input -->
              <div class="mb-4">
                  <div data-mdb-input-init class="form-outline">
                    <input type="password" name="password" class="form-control form-control-lg" />
                    <label class="form-label text-light">Password</label>
                  </div>
                @error('password')
                      <div id="textExample1" class="form-text">
                        <div style="color: red; font-display: italic"> *{{ $message }}</div>
                      </div>
                     @enderror
                          
              </div>
              
            
              <!-- 2 column grid layout for inline styling -->
              <div class="row mb-4">
                <div class="col d-flex justify-content-center">
                  <!-- Checkbox -->
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox"  checked />
                    <label class="form-check-label" for="form1Example3"> Remember me </label>
                  </div>
                </div>
            
                <div class="col">
                  <!-- Simple link -->
                  <a href="{{ route('forgotPass') }}" class="fw-bold">Forgot password?</a>
                </div>

                
              </div>
            
              <!-- Submit button -->
              <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-lg btn-block">Sign in</button>
              <p class="text-center text-light mt-lg-3 mb-0">Chưa có tài khoản?  <a href="{{ route('registration') }}"
                class="fw-bold"><u>Đăng kí tại đây</u></a></p>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


@endsection
