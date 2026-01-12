
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','home')</title>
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
    <div class="me-3">
          <div class="row">
              <div class="col-2 ">
              
                @include('CRUD.sidebar')
                
              </div>

              <div class="col-10 ">
                    <div class="container-md pt-4">
                    <div class="pb-lg-5">
                      <div class="row g-4">
                        <div class="col-sm-6 col-lg-4 bg-white overflow-hidden rounded-6 me-3">
                          <div class="m-lg-5 py-12">
                            <section class="pt-4 text-center w-100">
                
                              <img src="https://mdbcdn.b-cdn.net/img/new/avatars/1.webp" class="rounded-circle shadow-4 mb-3" style="width: 150px;" alt="Bootstrap 5 Extended Avatar">
                              
                              <hr class="mt-5">
                              <h5>{{ $customer->userDetail->last_name ?? '' }} {{ $customer->userDetail->first_name ?? ''}}</h5> 
                             
                              <p>{{ $customer->email }}</p>
                            </section> 
                          </div> 
                          
                        </div>
                        <div class="col-6 col-lg-7 bg-white overflow-hidden rounded-6">
                          <div class="m-lg-5 py-12">
                            <h4>Thông tin cá nhân</h4>
                            <br>
                          <table class="table">
                            <tbody>
                              <tr>
                                <th>Biệt danh</th>
                                <td>{{ $customer->username }}</td>
                              </tr>
                              <tr>
                                <th>Ngày sinh</th>
                                <td>{{ $customer->userDetail->day_birth ?? 'dd' }}/{{ $customer->userDetail->month_birth ?? 'mm' }}/{{ $customer->userDetail->year_birth ?? 'yyyy'}}</td>
                              </tr>
                              <tr>
                                <th>Địa chỉ</th>
                                <td>{{ $customer->userDetail->address ?? '' }}</td>
                              </tr>
                              <tr>
                                <th>Số điện thoại</th>
                                <td>{{ $customer->userDetail->phone ?? '' }}</td>
                              </tr>
                              <tr>
                                <th>Giới tính</th>
                                <td>{{ $customer->userDetail->gender ?? '' }}</td>
                              </tr>

                            </tbody>
                            
                          </table> 
                        </div>
                        </div>

                        <div class="col-sm-6 col-lg-11 bg-white overflow-hidden rounded-6 ">
                          <div class="m-lg-5 py-12">
                            <div class="card-header"><h4 class="text-center">Hoạt động</h4></div>
                            <br>
                            <div class="row g-3">
                              <div class="col-12">
                                <h6 class="text-center"><em>Đánh giá và bình luận</em></h6>
                                <div class="row g-3 py-3">
                                  <div class="col-6">
                                    <div class=" card border overflow rounded-6 ps-3 pe-3 pt-3" style="width:525px">
                                    <div class="">
                                      <a href="#">
                                      <i class="fas fa-star text-warning"></i>
                                      <i class="fas fa-star  text-warning"></i>
                                      <i class="fas fa-star  text-warning"></i>
                                      <i class="fas fa-star  text-warning"></i>
                                      <i class="fas fa-star  text-warning"></i>                                     
                                    </a>
                                    <a href=""><p class="text-truncate"> Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsa repudiandae officia magni quam velit enim, laudantium ullam assumenda tempore, alias quasi hic harum ipsam quo sed. Nesciunt enim vel quaerat.</p></a>
                                    
                                    <div class="text-center hide"><i class="fas fa-caret-down fa-lg mb-2"></i></div>
                                    </div>
                                  </div>
                                  </div>
                                  
                                  <div class="col-6">
                                    <div class=" card border overflow rounded-6 ps-3 pe-3 pt-3 " style="width:525px">
                                      <div class="">
                                        <a href="#">
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star  text-warning"></i>
                                        <i class="fas fa-star  text-warning"></i>                                   
                                      </a>
                                      <a href=""><p class="text-truncate"> Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsa repudiandae officia magni quam velit enim, laudantium ullam assumenda tempore, alias quasi hic harum ipsam quo sed. Nesciunt enim vel quaerat.</p></a>
                                      <div class="text-center hide"><i class="fas fa-caret-down fa-lg mb-2"></i></div>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="col-6">
                                    <div class=" card border overflow rounded-6 ps-3 pe-3 pt-3" style="width:525px">
                                      <div class="">
                                        <a href="#">
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star  text-warning"></i>
                                        <i class="fas fa-star  text-warning"></i>
                                        <i class="fas fa-star  text-warning"></i>                                    
                                      </a>
                                      <a href=""><p class="text-truncate"> Lorem ipsum, dolor sit amet consectetur adipisicing elit.</p></a>
                                      <div class="text-center hide"><i class="fas fa-caret-down fa-lg mb-2"></i></div>
                                      </div>
                                    </div>
                                  </div>

                                  <div class="col-6">
                                    <div class=" card border overflow rounded-6 ps-3 pe-3 pt-3 " style="width:525px">
                                      <div class="">
                                        <a href="#">
                                        <i class="fas fa-star text-warning"></i>
                                        <i class="fas fa-star  text-warning"></i>
                                        <i class="fas fa-star  text-warning"></i>                                   
                                      </a>
                                      <a href=""><p class="text-truncate"> Lorem ipsum, dolor sit amet consectetur adipisicing elit. Ipsa repudiandae officia magni quam velit enim, laudantium ullam assumenda tempore, alias quasi hic harum ipsam quo sed. Nesciunt enim vel quaerat.</p></a>
                                      <div class="text-center hide"><i class="fas fa-caret-down fa-lg mb-2"></i></div>
                                      </div>
                                    </div>
                                  </div>

                                </div>
                                <div class="d-flex justify-content-center">
                                   <a href="#" type="button" class="btn btn-primary text-center">Xem tất cả<i class="fas fa-angles-right ms-2"></i></a>
                                </div>
                                 
                              </div>
                              <div class="col-12 mt-5">
                                <h6 class="text-center"><em>Lịch sử đơn hàng</em></h6>
                                
                              </div>
                            </div>
                          </div> 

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
    <script src="{{ asset('js/alertify.min.js') }}"></script>


  </body>

  <style>
    .hide {
  display: none;
}

.card:hover .hide {
  display: block;
  cursor: pointer;
}

a {
  color: inherit;
}
  </style>
</html>

