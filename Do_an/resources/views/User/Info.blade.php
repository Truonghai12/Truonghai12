<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','home')</title>
  @vite(['resources/sass/app.scss', 'resources/js/app.js'])
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <!-- Font Awesome -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
  />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <!-- Google Fonts Roboto -->
  <link
    rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap"
  />
  <!-- MDB -->
  <link rel="stylesheet" href="{{ asset('css/mdb.min.css') }}" />

  <link rel="stylesheet" href="{{ asset('css/alertify.min.css') }}">
</head>
<body>
  
  {{-- Header  --}}
  <header>
      @include('include.header')
  </header>

  {{-- body --}}
<body>
      
<section class="me-3" style="background-color: #f2f2f2">
  <div class=" container-md d-flex justify-content-center pt-5">
      <div class=" pb-lg-5">
        <div class="row g-4">
          <div class="col-12">
            <div class="bg-white overflow-hidden rounded-6">
              <section class="pt-4 text-center w-100">
                
                <img src="https://mdbcdn.b-cdn.net/img/new/avatars/1.webp" class="rounded-circle shadow-4 mb-3" style="width: 150px;" alt="Bootstrap 5 Extended Avatar">
                <h3>{{ $user->username }}</h3>
                <p>{{ $user->email }}</p>
              </section>
              <div class="m-lg-5 py-12">
                <ul class="list-group list-group-horizontal d-flex justify-content-around">
                  <li class="list-group-item border-0 ">           
                      <div class="d-flex align-items-center me-5">
                        <i class="fas fa-envelope fa-lg me-4 mb-sm-3 text-secondary "></i>
                        
                        <div class="text-form-footer ml-3">
                          <h5>Email</h5>
                          <p class="text-secondary">{{ $user->email }}</p>
                        </div>
                    </div>
                  </li>
                  <li class="list-group-item border-0">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-user fa-lg me-4 mb-sm-3 text-secondary "></i>
                      
                      <div class="text-form-footer ml-3">
                        <h5>Username</h5>
                        <p class="text-secondary">{{ $user->username }}</p>
                        
                      </div>
                  </div>
                  </li>
              
                </ul>
              </div>
            </div>
          </div>

          {{-- userDetail là phương thức được gọi trong model để thể hiện quan hệ giữa bảng user và userDetail (1-1) --}}
          <h3 class="ms-2 mt-5">Thông tin cá nhân</h3>
          <div class="col-12">
            <div class="bg-white overflow-hidden rounded-6">
              <div class="row m-lg-5 py-12">
                <div class="col-6">
                   <h5 class="ms-5 mb-5"> <em>--  Thông tin chính --</em></h5>
                <ul class="list-group  d-flex justify-content-around ms-5">
                  <li class="list-group-item border-0 ">           
                      <div class="d-flex align-items-center me-5">
                        <i class="fas fa-circle-user fa-lg me-4 mb-sm-3 text-secondary "></i>
                        
                        <div class="text-form-footer ml-3">
                          <h5>Họ tên</h5>
                          <p class="text-secondary"> {{ $user->userDetail->last_name ?? ''}} {{ $user->userDetail->first_name ?? 'Chưa có' }}</p>
                        </div>
                    </div>
                  </li>
                  
                  <li class="list-group-item border-0">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-phone fa-lg me-4 mb-sm-3 text-secondary "></i>
                      
                      <div class="text-form-footer ml-3">
                        <h5>Số điện thoại</h5>
                        <p class="text-secondary">{{ $user->userDetail->phone ?? 'Chưa có' }}</p>
                      </div>
                  </div>
                  </li>
                
                
                  <li class="list-group-item border-0 me-5">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-calendar fa-lg me-4 mb-sm-3 text-secondary "></i>
                      
                      <div class="text-form-footer ml-3">
                        <h5>Ngày sinh</h5>
                        <p class="text-secondary">{{ $user->userDetail->day_birth ?? 'dd' }}/{{ $user->userDetail->month_birth ?? 'mm' }}/{{ $user->userDetail->year_birth ?? 'yyyy' }}</p>
                      </div>
                  </div>
                  </li>
                  
                  <li class="list-group-item border-0 me-3 ">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-user-group fa-lg me-4 mb-sm-3 text-secondary "></i>
                      
                      <div class="text-form-footer ml-3">
                        <h5>Giới tính</h5>
                        <p class="text-secondary">{{ $user->userDetail->gender ?? 'Chưa có' }}</p>
                      </div>
                  </div>
                  </li>

                  <li class="list-group-item border-0 me-3 ">
                    <div class="d-flex align-items-center">
                      <i class="fas fa-location-dot fa-lg me-4 mb-sm-3 text-secondary "></i>
                      
                      <div class="text-form-footer ml-3">
                        <h5>Địa chỉ</h5>
                        <p class="text-secondary">{{ $user->userDetail->address ?? 'Chưa có'}}</p>
                      </div>
                  </div>
                  </li>
              
                </ul>
                </div>
                <div class="col-6">
                  <h5 class="ms-5 mb-5"> <em>--  Thông tin thanh toán --</em></h5>
                  <ul class="list-group  d-flex justify-content-around ms-5">
                    <li class="list-group-item border-0 ">           
                        <div class="d-flex align-items-center me-5">
                          <i class="far fa-address-card fa-lg me-4 mb-sm-3 text-secondary "></i>
                          
                          <div class="text-form-footer ml-3">
                            <h5>Tên thẻ</h5>
                            <p class="text-secondary">{{ $user->UserPayment->card_name ?? 'Chưa có' }} </p>
                          </div>
                      </div>
                    </li>
                    
                    <li class="list-group-item border-0">
                      <div class="d-flex align-items-center">
                        <i class="fas fa-credit-card fa-lg me-4 mb-sm-3 text-secondary "></i>
                        
                        <div class="text-form-footer ml-3">
                          <h5>Số thẻ</h5>
                          <p class="text-secondary"> {{ $user->UserPayment->card_number ?? 'Chưa có' }}</p>
                        </div>
                    </div>
                    </li>
                  
                  
                    <li class="list-group-item border-0 me-5">
                      <div class="d-flex align-items-center">
                        <i class="far fa-calendar-xmark fa-lg me-4 mb-sm-3 text-secondary "></i>
                        
                        <div class="text-form-footer ml-3">
                          <h5>Thời gian hết hạn</h5>
                          <p class="text-secondary">{{ $user->UserPayment->expire_date ?? 'Chưa có' }}</p>
                        </div>
                    </div>
                    </li>
                
                  </ul>
                </div>
                
                <div class="d-flex justify-content-center pt-2">
                    <a href="{{ route('User.Add') }}" class="btn btn-primary btn-lg">Chỉnh sửa thông tin</a>
                </div>
                  
              </div>

            
            </div>
          </div>

          <h3 class="ms-2 mt-5">Thay đổi mật khẩu</h3>
          <div class="col-12">
            <div class="bg-white overflow-hidden rounded-6">
              <form class="row m-lg-5 py-12" action="{{ route('checkPass') }}" method="POST">
                @csrf
                <ul class="list-group  d-flex justify-content-around ms-5">
                  <li class="list-group-item border-0 ">     
                    {{-- <i class="fas fa-circle-user fa-lg me-4 mb-sm-3 text-secondary "></i>       --}}
                    <div class=" me-5">                                      
                      <div class="text-form-footer ml-3">
                        <h5>Mật khẩu cũ</h5>
                        <div class="form-outlinev w-50" data-mdb-input-init>
                          <input type="password" name="old_password" class="form-control form-control " placeholder="*********" />
                        </div>
                        @error(Session('error'))
                          <div style="color: red; font-display: italic"> *{{ $message }}</div>
                        @enderror
                      </div>
                  </div>
                </li>
                  <li class="list-group-item border-0 ">     
                    {{-- <i class="fas fa-circle-user fa-lg me-4 mb-sm-3 text-secondary "></i>       --}}
                    <div class=" me-5">
                      
                      
                      <div class="text-form-footer ml-3">
                        <h5>Mật khẩu mới</h5>
                        <div class="form-outlinev w-50" data-mdb-input-init>
                          <input type="password" name="password" class="form-control form-control " placeholder="*********" />
                          @error('password')
                            <div style="color: red; font-display: italic"> *{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                  </div>
                </li>

                <li class="list-group-item border-0 ">     
                  {{-- <i class="fas fa-circle-user fa-lg me-4 mb-sm-3 text-secondary "></i>       --}}
                  <div class=" me-5">
                    
                    
                    <div class="text-form-footer ml-3">
                      <h5>Nhập lại mật khẩu</h5>
                      <div class="form-outlinev w-50" data-mdb-input-init>
                        <input type="password" name="password_confirmation" class="form-control form-control " placeholder="*********" />
                        @error('password_confirmation')
                          <div style="color: red; font-display: italic"> *{{ $message }}</div>
                        @enderror
                      </div>
                    </div>
                </div>
              </li>
              
                </ul>
                <div class="d-flex justify-content-center pt-2">
                  <button type="submit" class="btn btn-primary btn-lg">Thay đổi</button>
                </div>
                  
              </form>

            
            </div>
          </div>
        </div>
      </div>
  </div>
</section>

       
</body>

          {{-- footer  --}}
          
  <footer class="text-center text-lg-start bg-body-tertiary text-muted">
    @include('include.footer')
  </footer>


  
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>


{{-- js --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{ asset('js/mdb.umd.min.js') }}"> </script>
<script src="{{ asset('js/alertify.min.js') }}"> </script>

  @if (Session::has('success'))
    <script> 
       alertify.alert('Mật khẩu thay đổi thành công!').set('label', 'OK!'); 

    </script>
  @endif
  
 

  </body>
</html>