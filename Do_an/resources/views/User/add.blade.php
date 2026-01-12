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
  </head>
  <body>
    
    {{-- Header  --}}
    <header>
        @include('include.header')
    </header>

    {{-- body --}}
    <body>
      
    <section class="me-3" style="background-color: #f2f2f2">
        <div class=" container-md d-flex justify-content-center pt-5" style="width: 1116px">
            <div class=" pb-lg-5">
                <div class="row g-4">
                  <div class="col-12">
                    <div class="bg-white overflow-hidden rounded-6" style="width: 1116px">
                     
                      <div class="m-lg-5 py-12">
                        <h3 class="mt-5 mb-3 text-center">Thông tin cá nhân</h3>
                         <br>
                         @if ($errors->any())
                         <div class="alert alert-danger">
                             <ul>
                                 @foreach ($errors->all() as $error)
                                     <li>{{ $error }}</li>
                                 @endforeach
                             </ul>
                         </div>
                     @endif
                        <form action="{{ route('User.Store') }}" method="POST">
                          @csrf
                          <!-- 2 column grid layout with text inputs for the first and last names -->
                          <div class="row mb-4">          
                            <div class="col">
                              <div data-mdb-input-init class="form-outline">
                                <input value="{{ $user->userDetail->first_name ?? '' }}" type="text" name="first_name" class="form-control" />
                                <label class="form-label" for="form6Example1">Tên</label>
                              </div>
                              <div id="textExample1" class="form-text">
                                Tên chỉ được nhập tối đa 10 chữ
                              </div>
                            </div>
                            <div class="col">
                              <div data-mdb-input-init class="form-outline">
                                <input type="text" value="{{ $user->userDetail->last_name ?? ''}}" name="last_name" class="form-control" />
                                <label class="form-label" for="form6Example2">Họ</label>
                              </div>
                            </div>
                          </div>

                          <div class="row mb-4">
                            <strong class="ms-1 mb-1 text-secondary">Ngày sinh</strong>
                            <div class="col">
                              <div data-mdb-input-init class="form-outline">
                                <input type="number" id="day_birth" value="{{ $user->userDetail->day_birth ?? ''}}" name="day_birth" class="form-control" maxlength="2" />
                                <label class="form-label" for="form6Example1">Ngày</label>
                              </div>
                            </div>
                            
                            <div class="col">
                              <div data-mdb-input-init class="form-outline">
                                <input type="number" value="{{ $user->userDetail->month_birth ?? ''}}" name="month_birth" class="form-control" />
                                <label class="form-label" for="form6Example2">Tháng</label>
                              </div>
                            </div>
                            <div class="col">
                              <div data-mdb-input-init class="form-outline">
                                <input type="number" id="year_birth" value="{{ $user->userDetail->year_birth ?? ''}}" name="year_birth" class="form-control" />
                                <label class="form-label" for="form6Example1">Năm</label>
                              </div>
                            </div>
                          </div>
                        
                          <!-- Text input -->
                          <div data-mdb-input-init class="form-outline mb-4">
                            <input type="tel" id="phone" value="{{ $user->userDetail->phone ?? ''}}" name="phone" class="form-control" />
                            <label class="form-label" for="form6Example3">Số điện thoại</label>
                          </div>
                        
                          <!-- Text input -->
                          <div data-mdb-input-init class="form-outline mb-4">
                            <input type="text" value="{{ $user->userDetail->address ?? ''}}" name="address" class="form-control" />
                            <label class="form-label" for="form6Example4">Địa chỉ</label>
                          </div>
                        
                          <!-- Email input -->
                          <div >
                            <select class="form-control border-secondary" name="gender" aria-label="Default select example">
                              <option selected>Giới tính</option>
                              <option value="1" {{ $user->userDetail->gender == 'Nam' ? 'selected' : '' }} >Nam</option>
                              <option value="0" {{ $user->userDetail->gender == 'Nữ' ? 'selected' : '' }} >Nữ</option>
                            </select>
                          </div>
                          <br>
                        
                          <!-- Number input -->
                        
                          <!-- Message input -->
                          <div data-mdb-input-init class="form-outline mb-4">
                            <textarea class="form-control" name="" rows="4"></textarea>
                            <label class="form-label" for="form6Example7">Ghi chú</label>
                          </div>

                        
                          <!-- Submit button -->
                          <br>
                            <hr class="border border-1 border-dark">

                            <div class="row gy-3">
                              <h5 class="mt-4 ">Thông tin thanh toán</h5>
                              <div class="col-md-6">
                                <div  data-mdb-input-init class="form-outline">
                                  <input value="{{ $user->UserPayment->card_number }}" type="text" id="cc-name" name="card_name" class="form-control" />
                                  <label class="form-label">Tên thẻ</label>
                                </div>
                              </div>
                              
                              <div class="col-md-6">
                                <div  data-mdb-input-init class="form-outline">
                                  <input value="{{ $user->UserPayment->card_number }}" type="text" id="cc-number"name="card_number" class="form-control" />
                                  <label class="form-label" >Số thẻ</label>
                                </div>
                              </div>

                              <div class="col-md-3">
                                <div  data-mdb-input-init class="form-outline">
                                  <input value="{{ $user->UserPayment->expire_date }}" type="text" id="cc-expiration" name="expire_date" class="form-control" />
                                  <label class="form-label">Hết hạn</label>
                                </div>
                              </div>

                              <div class="col-md-3">
                                <div  data-mdb-input-init class="form-outline">
                                  <input value="{{ $user->UserPayment->cvv_code }}" type="text" id="cc-cvv" name="cvv_code" class="form-control" />
                                  <label class="form-label" >Cvv</label>
                                </div>
                              </div>
                            </div>

                            <div class="d-flex justify-content-center pt-2 mt-5">
                              <a href="{{ route('User.Profile') }}" class="btn btn-secondary btn-lg">Hủy</a>
                              <div class="ms-3"></div>
                              <button type="submit" class="btn btn-primary btn-lg">Cập nhật</button>
                          </div>
                        </form>

                      </div>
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
    <script src="{{ asset('js/mdb.umd.min.js') }}"> </script>

    <script>
       document.getElementById('cc-number').addEventListener('input', function (e) {
    var target = e.target,
        position = target.selectionEnd,
        length = target.value.length;
    
    // Chỉ nhập trường số
    target.value = target.value.replace(/\D/g, '');
    
    // mỗi lần viết 4 số cách ra 1 khoảng
    target.value = target.value.replace(/(\d{4}(?=\d))/g, '$1 ');

    // giới hạn 16 số
    target.value = target.value.slice(0,19);
    // ngăn con trỏ chuột nhảy vào đoạn khoản trắng
    target.selectionEnd = Math.max(position - (length - target.value.length), 0); 
  });

  document.getElementById('cc-name').addEventListener('input', function (e) {
    var target = e.target;
    
    // Đổi mọi giá trị nhập thành in hoa
    target.value = target.value.toUpperCase();
  });

  document.getElementById('cc-cvv').addEventListener('input', function (e) {
    var target = e.target;
    
    // giới hạn 3 số
    target.value = target.value.slice(0,3);
  });

  document.getElementById('cc-expiration').addEventListener('input', function (e) {
  var target = e.target, position = target.selectionEnd, length = target.value.length;
  
  // Remove all non-digits
  target.value = target.value.replace(/\D/g, '');
  
  // Limit to 4 digits
  target.value = target.value.slice(0, 4);
  
  // Add a dash after the first two digits (but not at the end)
  target.value = target.value.replace(/(\d{2}(?=\d))/g, '$1/');
  
  // Prevent the cursor from jumping to the end in most browsers
  target.selectionEnd = Math.max(position - (length - target.value.length), 0);
  });

  document.getElementById('day_birth').addEventListener('input', function (e) {
    var target = e.target;
    
    target.value = target.value.replace(/\D/g, '');
    target.value = target.value.slice(0, 2);
  });



  document.getElementById('month_birth').addEventListener('input', function (e) {
    var target = e.target;
    
    target.value = target.value.replace(/\D/g, '');
    target.value = target.value.slice(0, 2);
  });

  document.getElementById('year_birth').addEventListener('input', function (e) {
    var target = e.target;
    
    target.value = target.value.replace(/\D/g, '');
    target.value = target.value.slice(0, 4);
  });

  document.getElementById('phone').addEventListener('input', function (e) {
    var target = e.target;
    
    target.value = target.value.replace(/\D/g, '');
    target.value = target.value.slice(0, 10);
  });
    </script>

  </body>
</html>