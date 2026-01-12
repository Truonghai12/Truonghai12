@extends('Home.layout')

@section('content1')

{{-- 
    <div class="mt-4 justify-content-center" style="width: 30%">
      @if (session('error'))
        <script>
          alert('{{ session('error') }}')
        </script>
      @endif
    </div> --}}


{{-- carousel --}}
 
</div>

{{-- Row product 1 --}}
<section style="background-color: #eeeeee">
  <main class="">

  {{-- Jumbotron --}}
      <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="{{ asset('/storage/image/slideshow-image-1.jpg') }}" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <a class="btn btn-dark mb-3" href="{{ route('category') }}">Tìm hiểu thêm</a>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('/storage/image/slideshow-image-2.png') }}" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <a class="btn btn-dark mb-3" href="">Xem thêm</a>
              <p>Some representative placeholder content for the second slide.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('/storage/image/slideshow-image-3.png') }}" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <a class="btn btn-dark mb-3" href="">Xem thêm</a>
              <p>Some representative placeholder content for the third slide.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('/storage/image/slideshow-image-4.png') }}" class="d-block w-100" alt="...">
            <div class="carousel-caption d-none d-md-block">
              <a class="btn btn-dark mb-3" href="">Xem thêm</a>
              <p>Some representative placeholder content for the first slide.</p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>

      <div class="container pt-5 text-center">
        <h1 class="mb-3 display-5">Có gì ở chúng tôi</h1>
        <h6 class="mb-3 ">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Maiores facilis ut dolorem, eaque deserunt magnam consectetur debitis in esse voluptates laudantium libero porro! Saepe autem quos tenetur? In, atque illum. Lorem ipsum dolor sit amet consectetur adipisicing elit. Temporibus iste atque numquam voluptatibus voluptatum labore excepturi suscipit assumenda consectetur beatae dolores, incidunt quasi fuga debitis porro dolore vero, deserunt sunt? Lorem ipsum dolor sit amet consectetur adipisicing elit. Reprehenderit, voluptatibus debitis tenetur pariatur beatae ea vel architecto maxime nulla porro voluptatem aliquam aut facere, a quos incidunt soluta natus tempora! Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis laborum cum blanditiis officia natus autem tenetur adipisci dolorum id! Asperiores saepe tenetur repudiandae dolore corporis eveniet iure perferendis tempore necessitatibus?
        </h6>
        <a data-mdb-ripple-init class="btn btn-primary" href="" role="button">Call to action</a>
      </div>
      
  <br>
        <h1 class="display-5 text-center mt-lg-5 mb-5">Sản phẩm nổi bật</h1>

    {{-- Product row 1 --}}
    <div class="text-center">
      <ul class="container nav nav-tabs mt-2 d-flex justify-content-center"  id="productTab" role="tablist">
        
      <li class="nav-item rounded-3 ms-2" role="presentation">
          <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#new"
              type="button" role="tab" aria-controls="description" aria-selected="true">Mới nhất</button>
      </li>
      <li class="nav-item ms-2" role="presentation">
          <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#sales" type="button"
              role="tab" aria-controls="specs" aria-selected="false">Ưu đãi</button>
      </li>
      <li class="nav-item ms-2" role="presentation">
          <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button"
              role="tab" aria-controls="reviews" aria-selected="false">Giá sinh viên</button>
      </li>
  </ul>
    </div>
    

    <div class="tab-content container" id="productTabContent">
      <div class="tab-pane fade show active" id="new" role="tabpanel" aria-labelledby="description-tab">
        <div class="container py-5">
          <div class="row row-cols-1 row-cols-md-2 g-5">
      
            @foreach ($products as $prods)
                <div class="col-md-12 col-lg-3 mb-4 mb-lg-0">
                  <div class="card rounded-7 shadow-0" style="height:600px; width:305px; background-color: white" >
                    <div class="d-flex p-2 pb-3">
                      <div class="me-auto p-2">
                          @auth
                      @if ($prods->favorite)
                        <a title="Bỏ thích" href="{{ route('product.favorite',$prods->id) }}"><i class="heartIcon fas fa-heart fa-lg" style="cursor: pointer"></i></a>  
                        @else             
                      <a title="Thích" href="{{ route('product.favorite',$prods->id) }}">
                        <i class="heartIcon far fa-heart fa-lg" style="cursor: pointer"></i>
                      </a>
                      @endif
                    @endauth
                      </div>
                    
                    {{-- // Giải thích sau  --}}
                      @if (Carbon\Carbon::parse($prods->created_at)->gte(Carbon\Carbon::now()->subDay(3)))
                      <div
                      class="bg-info rounded-circle mt-2 d-flex align-items-center justify-content-center shadow-1-strong me-1"
                      style="width: 37px; height: 25px;">
                      <p  class="text-white mb-0 small"><small>Mới</small></p>
                    </div>
                    @endif
      
                    @if ($prods->sale_price)
                      <div
                      class="bg-warning rounded-circle d-flex align-items-center justify-content-center mt-2 shadow-1-strong"
                      style="width: 37px; height: 25px;">
                      <p class="text-white mb-0 small"><small>-{{ round(abs(($prods->price - $prods->sale_price) / $prods->price * 100)) }}%</small></p>
                    </div>
                    @endif
      
                    
                    
                  </div>
                  <div class="text-center" style="width=226px; height=226px">
                    <a href="{{ route('productDetail', $prods->id) }}" class="bg-image hover-zoom">
                    <img src="{{ Storage::url($prods->image) }} " height="200px" width="250px"
                    class="img-top" alt="Laptop"   />
                  </a>
                  </div>
                  
                  
                  <div class="card-body">
                    <div class=" justify-content-between mb-4 mt-2">
                      <h5 class="text-center mb-0  text-truncate" title="{{ $prods->name }}" style="max-width:400px">{{ $prods->name }}</h5>
      
                    </div>
                    <div class="text-center mb-2">
      
                      <div class="ms-auto text-warning">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>  
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <span class="text-dark ms-1" >(23)</span>
                    </div>
                  </div>
                  <div class="mt-5"></div>
                  <br>
                  <div class="text-center">
                    <div class="">
                        <h5 class="text-dark mb-3">{{ number_format($prods->sale_price, 0 , ',' , '.') }} đ</h5>
                      <h6 class="text-muted mb-0"><del>{{ number_format($prods->price, 0 , ',' , '.') }} đ</del></h6>
                    </div>
                  </div>
      
                </div>
                @auth               
                    <a href="{{ route('cart.add',$prods->id) }}" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init>Thêm vào giỏ</a>               
                @else
                    <a  href="#exampleModalToggle1" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init  data-mdb-modal-init>Thêm vào giỏ</a>

                    <div class="modal fade" id="exampleModalToggle1" aria-hidden="true" aria-labelledby="exampleModalToggleLabel1" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title text-center ms-2" id="exampleModalToggleLabel1">Vui lòng đăng nhập để thực hiện chức năng này</h5>
                          </div>
                          <div class="modal-body pb-0">
                            <form class="p-2" action="{{ route('loginPost') }}" method="POST">
                              @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif


                                @if (Session::has('error'))
                                    <div class="alert alert-danger">{{ session::get('error') }}</div>
                                @endif
                              @csrf
                              <!-- Email input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                  <label class="form-label" for="form1Example1">Địa chỉ Email</label>
                                </div>
                                @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>       
                                @enderror
                              </div>
                              
                              <!-- Password input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="password" name="password" class="form-control" />
                                  <label class="form-label" for="form1Example2">Password</label>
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
                                    <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
                                    <label class="form-check-label" for="form1Example3"> Remember me </label>
                                  </div>
                                </div>
                            
                                <div class="col">
                                  <!-- Simple link -->
                                  <a href="{{ route('forgotPass') }}">Forgot password?</a>
                                </div>
                              </div>
                            
                              <!-- Submit button -->
                              <div class="d-flex flex-column align-items-center">
                                <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Sign in</button>
                                <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle22" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                                  Đăng kí tại đây
                                </button>
                              </div>
                            
                            </form>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>      
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Second modal dialog -->
                    <div class="modal fade" id="exampleModalToggle22" aria-hidden="true" aria-labelledby="exampleModalToggleLabel22" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalToggleLabel22">Đăng kí</h5>
                          </div>
                          <div class="modal-body pb-0">

                          <form action="{{ route('registrationPost') }}" method="POST" class="p-2">
                            @csrf
                            <div class=" mb-4">
                              <div data-mdb-input-init class="form-outline ">
                                <input type="text" value="{{ old('username') }}" name="username" class="form-control" />
                                <label class="form-label">Username</label>
                                
                              </div>
                                @error('username')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                                
                              @enderror
                            </div>
                            <div class="mb-4">
                              <div data-mdb-input-init class="form-outline">
                                <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                <label class="form-label">Email</label>
                              </div>
                            @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>
                                @enderror
                                      
                          </div>
                        
                          <div class="mb-4">
                            <div data-mdb-input-init class="form-outline">
                              <input type="password" name="password" class="form-control" />
                              <label class="form-label">Mật khẩu</label>
                            </div>
                          @error('password')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                    
                        </div>
        
                        <div class="mb-4">
                          <div data-mdb-input-init class="form-outline">
                            <input type="password" name="password_confirmation" class="form-control" />
                            <label class="form-label">Nhập lại mật khẩu</label>
                          </div>
                          @error('password_confirmation')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                  
                        </div>

                        <div class="form-check d-flex justify-content-center mb-4">
                          <input class="form-check-input me-2" type="checkbox" value="" id="form2Example33" checked />
                          <label class="form-check-label" for="form2Example33">
                            I agree to sign up for terms and services
                          </label>
                        </div>

                        <div class="text-center">
                          <p class="mb-2">hoặc đăng kí bằng:</p>
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-facebook-f"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-google"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-twitter"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-github"></i>
                          </button>
                    
                      </div>
                      <div class="d-flex flex-column align-items-center mt-3">
                          <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Tạo tài khoản</button>
                          <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle1" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                            Quay lại đăng nhập
                          </button>
                        </div>
                      </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>
              @endauth
              
                
              </div>
            </div>
            @endforeach
          
      
          </div>
          <div class="d-flex justify-content-center mt-3 ">
            <a class="more-btn btn btn-tertiary btn-lg" data-mdb-ripple-init data-mdb-ripple-color="light" href="{{ route('categories_products_new') }}" role="button">
              Xem thêm
              <i class="fas fa-angles-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="sales" role="tabpanel" aria-labelledby="specs-tab">
        <div class="container py-5">
          <div class="row row-cols-1 row-cols-md-2 g-5">
      
            @foreach ($sale_prods as $prods)
                <div class="col-md-12 col-lg-3 mb-4 mb-lg-0">
                  <div class="card rounded-7 shadow-0" style="height:600px; width:305px; background-color: white" >
                    <div class="d-flex p-2 pb-3">
                      <div class="me-auto p-2">
                          @auth
                      @if ($prods->favorite)
                        <a title="Bỏ thích" href="{{ route('product.favorite',$prods->id) }}"><i class="heartIcon fas fa-heart fa-lg" style="cursor: pointer"></i></a>  
                        @else             
                      <a title="Thích" href="{{ route('product.favorite',$prods->id) }}">
                        <i class="heartIcon far fa-heart fa-lg" style="cursor: pointer"></i>
                      </a>
                      @endif
                    @endauth
                      </div>
                    
                    {{-- // Giải thích sau  --}}
                      @if (Carbon\Carbon::parse($prods->created_at)->gte(Carbon\Carbon::now()->subDay(3)))
                      <div
                      class="bg-info rounded-circle mt-2 d-flex align-items-center justify-content-center shadow-1-strong me-1"
                      style="width: 37px; height: 25px;">
                      <p  class="text-white mb-0 small"><small>Mới</small></p>
                    </div>
                    @endif
      
                    @if ($prods->sale_price)
                      <div
                      class="bg-warning rounded-circle d-flex align-items-center justify-content-center mt-2 shadow-1-strong"
                      style="width: 37px; height: 25px;">
                      <p class="text-white mb-0 small"><small>-{{ round(abs(($prods->price - $prods->sale_price) / $prods->price * 100)) }}%</small></p>
                    </div>
                    @endif
      
                    
                    
                  </div>
                  <div class="text-center" style="width=226px; height=226px">
                    <a href="{{ route('productDetail', $prods->id) }}" class="bg-image hover-zoom">
                    <img src="{{ Storage::url($prods->image) }} " height="200px" width="250px"
                    class="img-top" alt="Laptop"   />
                  </a>
                  </div>
                  
                  
                  <div class="card-body">
                    <div class=" justify-content-between mb-4 mt-2">
                      <h5 class="text-center mb-0  text-truncate" title="{{ $prods->name }}" style="max-width:400px">{{ $prods->name }}</h5>
      
                    </div>
                    <div class="text-center mb-2">
      
                      <div class="ms-auto text-warning">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>  
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <span class="text-dark ms-1" >(23)</span>
                    </div>
                  </div>
                  <div class="mt-5"></div>
                  <br>
                  <div class="text-center">
                    <div class="">
                        <h5 class="text-dark mb-3">{{ number_format($prods->sale_price, 0 , ',' , '.') }} đ</h5>
                      <h6 class="text-muted mb-0"><del>{{ number_format($prods->price, 0 , ',' , '.') }} đ</del></h6>
                    </div>
                  </div>
      
                </div>
                @auth               
                    <a href="{{ route('cart.add',$prods->id) }}" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init>Thêm vào giỏ</a>               
                @else
                    <a  href="#exampleModalToggle1" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init  data-mdb-modal-init>Thêm vào giỏ</a>

                    <div class="modal fade" id="exampleModalToggle1" aria-hidden="true" aria-labelledby="exampleModalToggleLabel1" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title text-center ms-2" id="exampleModalToggleLabel1">Vui lòng đăng nhập để thực hiện chức năng này</h5>
                          </div>
                          <div class="modal-body pb-0">
                            <form class="p-2" action="{{ route('loginPost') }}" method="POST">
                              @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif


                                @if (Session::has('error'))
                                    <div class="alert alert-danger">{{ session::get('error') }}</div>
                                @endif
                              @csrf
                              <!-- Email input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                  <label class="form-label" for="form1Example1">Địa chỉ Email</label>
                                </div>
                                @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>       
                                @enderror
                              </div>
                              
                              <!-- Password input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="password" name="password" class="form-control" />
                                  <label class="form-label" for="form1Example2">Password</label>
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
                                    <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
                                    <label class="form-check-label" for="form1Example3"> Remember me </label>
                                  </div>
                                </div>
                            
                                <div class="col">
                                  <!-- Simple link -->
                                  <a href="{{ route('forgotPass') }}">Forgot password?</a>
                                </div>
                              </div>
                            
                              <!-- Submit button -->
                              <div class="d-flex flex-column align-items-center">
                                <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Sign in</button>
                                <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle22" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                                  Đăng kí tại đây
                                </button>
                              </div>
                            
                            </form>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>      
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Second modal dialog -->
                    <div class="modal fade" id="exampleModalToggle22" aria-hidden="true" aria-labelledby="exampleModalToggleLabel22" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalToggleLabel22">Đăng kí</h5>
                          </div>
                          <div class="modal-body pb-0">

                          <form action="{{ route('registrationPost') }}" method="POST" class="p-2">
                            @csrf
                            <div class=" mb-4">
                              <div data-mdb-input-init class="form-outline ">
                                <input type="text" value="{{ old('username') }}" name="username" class="form-control" />
                                <label class="form-label">Username</label>
                                
                              </div>
                                @error('username')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                                
                              @enderror
                            </div>
                            <div class="mb-4">
                              <div data-mdb-input-init class="form-outline">
                                <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                <label class="form-label">Email</label>
                              </div>
                            @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>
                                @enderror
                                      
                          </div>
                        
                          <div class="mb-4">
                            <div data-mdb-input-init class="form-outline">
                              <input type="password" name="password" class="form-control" />
                              <label class="form-label">Mật khẩu</label>
                            </div>
                          @error('password')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                    
                        </div>
        
                        <div class="mb-4">
                          <div data-mdb-input-init class="form-outline">
                            <input type="password" name="password_confirmation" class="form-control" />
                            <label class="form-label">Nhập lại mật khẩu</label>
                          </div>
                          @error('password_confirmation')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                  
                        </div>

                        <div class="form-check d-flex justify-content-center mb-4">
                          <input class="form-check-input me-2" type="checkbox" value="" id="form2Example33" checked />
                          <label class="form-check-label" for="form2Example33">
                            I agree to sign up for terms and services
                          </label>
                        </div>

                        <div class="text-center">
                          <p class="mb-2">hoặc đăng kí bằng:</p>
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-facebook-f"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-google"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-twitter"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-github"></i>
                          </button>
                    
                      </div>
                      <div class="d-flex flex-column align-items-center mt-3">
                          <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Tạo tài khoản</button>
                          <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle1" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                            Quay lại đăng nhập
                          </button>
                        </div>
                      </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>
              @endauth
              
                
              </div>
            </div>
            @endforeach
          
      
          </div>
          <div class="d-flex justify-content-center mt-3 ">
            <a class="more-btn btn btn-tertiary btn-lg" data-mdb-ripple-init data-mdb-ripple-color="light" href="{{ route('categories_products_sale') }}" role="button">
              Xem thêm
              <i class="fas fa-angles-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
      <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
        <div class="container py-5">
          <div class="row row-cols-1 row-cols-md-2 g-5">
      
            @foreach ($cheap_prods as $prods)
                <div class="col-md-12 col-lg-3 mb-4 mb-lg-0">
                  <div class="card rounded-7 shadow-0" style="height:600px; width:305px; background-color: white" >
                    <div class="d-flex p-2 pb-3">
                      <div class="me-auto p-2">
                          @auth
                      @if ($prods->favorite)
                        <a title="Bỏ thích" href="{{ route('product.favorite',$prods->id) }}"><i class="heartIcon fas fa-heart fa-lg" style="cursor: pointer"></i></a>  
                        @else             
                      <a title="Thích" href="{{ route('product.favorite',$prods->id) }}">
                        <i class="heartIcon far fa-heart fa-lg" style="cursor: pointer"></i>
                      </a>
                      @endif
                    @endauth
                      </div>
                    
                    {{-- // Giải thích sau  --}}
                      @if (Carbon\Carbon::parse($prods->created_at)->gte(Carbon\Carbon::now()->subDay(3)))
                      <div
                      class="bg-info rounded-circle mt-2 d-flex align-items-center justify-content-center shadow-1-strong me-1"
                      style="width: 37px; height: 25px;">
                      <p  class="text-white mb-0 small"><small>Mới</small></p>
                    </div>
                    @endif
      
                    @if ($prods->sale_price)
                      <div
                      class="bg-warning rounded-circle d-flex align-items-center justify-content-center mt-2 shadow-1-strong"
                      style="width: 37px; height: 25px;">
                      <p class="text-white mb-0 small"><small>-{{ round(abs(($prods->price - $prods->sale_price) / $prods->price * 100)) }}%</small></p>
                    </div>
                    @endif
      
                    
                    
                  </div>
                  <div class="text-center" style="width=226px; height=226px">
                    <a href="{{ route('productDetail', $prods->id) }}" class="bg-image hover-zoom">
                    <img src="{{ Storage::url($prods->image) }} " height="200px" width="250px"
                    class="img-top" alt="Laptop"   />
                  </a>
                  </div>
                  
                  
                  <div class="card-body">
                    <div class=" justify-content-between mb-4 mt-2">
                      <h5 class="text-center mb-0  text-truncate" title="{{ $prods->name }}" style="max-width:400px">{{ $prods->name }}</h5>
      
                    </div>
                    <div class="text-center mb-2">
      
                      <div class="ms-auto text-warning">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>  
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <span class="text-dark ms-1" >(23)</span>
                    </div>
                  </div>
                  <div class="mt-5"></div>
                  <br>
                  <div class="text-center">
                    <div class="">
                        <h5 class="text-dark mb-3">{{ number_format($prods->sale_price, 0 , ',' , '.') }} đ</h5>
                      <h6 class="text-muted mb-0"><del>{{ number_format($prods->price, 0 , ',' , '.') }} đ</del></h6>
                    </div>
                  </div>
      
                </div>
                @auth               
                    <a href="{{ route('cart.add',$prods->id) }}" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init>Thêm vào giỏ</a>               
                @else
                    <a  href="#exampleModalToggle1" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init  data-mdb-modal-init>Thêm vào giỏ</a>

                    <div class="modal fade" id="exampleModalToggle1" aria-hidden="true" aria-labelledby="exampleModalToggleLabel1" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title text-center ms-2" id="exampleModalToggleLabel1">Vui lòng đăng nhập để thực hiện chức năng này</h5>
                          </div>
                          <div class="modal-body pb-0">
                            <form class="p-2" action="{{ route('loginPost') }}" method="POST">
                              @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif


                                @if (Session::has('error'))
                                    <div class="alert alert-danger">{{ session::get('error') }}</div>
                                @endif
                              @csrf
                              <!-- Email input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                  <label class="form-label" for="form1Example1">Địa chỉ Email</label>
                                </div>
                                @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>       
                                @enderror
                              </div>
                              
                              <!-- Password input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="password" name="password" class="form-control" />
                                  <label class="form-label" for="form1Example2">Password</label>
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
                                    <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
                                    <label class="form-check-label" for="form1Example3"> Remember me </label>
                                  </div>
                                </div>
                            
                                <div class="col">
                                  <!-- Simple link -->
                                  <a href="{{ route('forgotPass') }}">Forgot password?</a>
                                </div>
                              </div>
                            
                              <!-- Submit button -->
                              <div class="d-flex flex-column align-items-center">
                                <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Sign in</button>
                                <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle22" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                                  Đăng kí tại đây
                                </button>
                              </div>
                            
                            </form>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>      
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Second modal dialog -->
                    <div class="modal fade" id="exampleModalToggle22" aria-hidden="true" aria-labelledby="exampleModalToggleLabel22" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalToggleLabel22">Đăng kí</h5>
                          </div>
                          <div class="modal-body pb-0">

                          <form action="{{ route('registrationPost') }}" method="POST" class="p-2">
                            @csrf
                            <div class=" mb-4">
                              <div data-mdb-input-init class="form-outline ">
                                <input type="text" value="{{ old('username') }}" name="username" class="form-control" />
                                <label class="form-label">Username</label>
                                
                              </div>
                                @error('username')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                                
                              @enderror
                            </div>
                            <div class="mb-4">
                              <div data-mdb-input-init class="form-outline">
                                <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                <label class="form-label">Email</label>
                              </div>
                            @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>
                                @enderror
                                      
                          </div>
                        
                          <div class="mb-4">
                            <div data-mdb-input-init class="form-outline">
                              <input type="password" name="password" class="form-control" />
                              <label class="form-label">Mật khẩu</label>
                            </div>
                          @error('password')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                    
                        </div>
        
                        <div class="mb-4">
                          <div data-mdb-input-init class="form-outline">
                            <input type="password" name="password_confirmation" class="form-control" />
                            <label class="form-label">Nhập lại mật khẩu</label>
                          </div>
                          @error('password_confirmation')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                  
                        </div>

                        <div class="form-check d-flex justify-content-center mb-4">
                          <input class="form-check-input me-2" type="checkbox" value="" id="form2Example33" checked />
                          <label class="form-check-label" for="form2Example33">
                            I agree to sign up for terms and services
                          </label>
                        </div>

                        <div class="text-center">
                          <p class="mb-2">hoặc đăng kí bằng:</p>
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-facebook-f"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-google"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-twitter"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-github"></i>
                          </button>
                    
                      </div>
                      <div class="d-flex flex-column align-items-center mt-3">
                          <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Tạo tài khoản</button>
                          <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle1" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                            Quay lại đăng nhập
                          </button>
                        </div>
                      </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>
              @endauth
              
                
              </div>
            </div>
            @endforeach
          
      
          </div>
          
        </div>
      </div>
  </div>



    <div class=" container bg-image mt-3">
      <img src="https://images3.alphacoders.com/134/1342223.png" class="object-cover img-fluid rounded" />
      <a href="#!" >
        <br>
        <div class="mask " >
          <div class="d-flex flex-column justify-content-center align-items-center mt-lg-5" style="height: 125%">
            <br>
            <h2 class="text-white mb-0">Dell Inspiron</h2>
            <p class="text-white ms-1">Ưu đãi lên đến 8.5 triệu. Thu cũ đổi mới hỗ trợ thêm 2 triệu</p>
        
            <p class="text-white mb-0"><button type="button" class=" mb-3 btn btn-dark btn-rounded" data-mdb-ripple-init>Mua ngay</button></p>
            <button type="button" class="btn btn-light btn-rounded" data-mdb-ripple-init>Tìm hiểu thêm</button>

          </div>
        </div>
      </a>
    </div>
    <div class=" container bg-image mt-3">
      <img src="https://images2.alphacoders.com/927/927191.jpg" class="object-cover img-fluid rounded" />
      <a href="#!" >
        <br>
        <div class="mask " >
          <div class="d-flex flex-column justify-content-center align-items-center mt-lg-5" style="height: 125%">
            <br>
            <h2 class="text-white mb-0">Dell Inspiron</h2>
            <p class="text-white ms-1">Ưu đãi lên đến 8.5 triệu. Thu cũ đổi mới hỗ trợ thêm 2 triệu</p>
        
            <p class="text-white mb-0"><button type="button" class=" mb-3 btn btn-dark btn-rounded" data-mdb-ripple-init>Mua ngay</button></p>
              <button type="button" class="btn btn-light btn-rounded" data-mdb-ripple-init>Tìm hiểu thêm</button>

          </div>
        </div>
      </a>
    </div>
    <div class=" container bg-image mt-3">
      <img src="https://images6.alphacoders.com/134/1343207.png" class="object-cover img-fluid rounded" />
      <a href="#!" >
        <br>
        <div class="mask " >
          <div class="d-flex flex-column justify-content-center align-items-center mt-lg-5" style="height: 125%">
            <br>
            <h2 class="text-white mb-0">Dell Inspiron</h2>
            <p class="text-white ms-1">Ưu đãi lên đến 8.5 triệu. Thu cũ đổi mới hỗ trợ thêm 2 triệu</p>
        
            <p class="text-white mb-0"><button type="button" class=" mb-3 btn btn-dark btn-rounded" data-mdb-ripple-init>Mua ngay</button></p>
            <button type="button" class="btn btn-light btn-rounded" data-mdb-ripple-init>Tìm hiểu thêm</button>

          </div>
        </div>
      </a>
    </div>

    <br>
    {{-- Product row 2 --}}
    <h1 class="text-center mt-lg-5 display-5">Gợi ý dành cho bạn</h1>

    <div class="container py-5">
      <div class="row row-cols-lg-4 g-4">
        {{-- <marquee behavior="scroll" direction="left"></marquee> --}}
        @foreach ($suggest_prods as $sale_prod)
        <div class="col-md-12 col-lg-3 mb-4 mb-lg-0">
          <div class="card rounded-7 shadow-0" style="height:600px; width:305px; background-color: white" >
            <div class="d-flex p-3 pb-3">
              <div class="me-auto p-2">
                    @auth
                      @if ($sale_prod->favorite)
                        <a title="Bỏ thích" href="{{ route('product.favorite',$sale_prod->id) }}"><i class="heartIcon fas fa-heart fa-lg" style="cursor: pointer"></i></a>  
                        @else             
                      <a title="Thích" href="{{ route('product.favorite',$sale_prod->id) }}">
                        <i class="heartIcon far fa-heart fa-lg" style="cursor: pointer"></i>
                      </a>
                      @endif
                    @endauth
                </div>
            @if ($sale_prod->sale_price)
              <div
              class="bg-warning rounded-circle d-flex align-items-center justify-content-center shadow-1-strong mt-2"
              style="width: 37px; height: 25px;">
              <p class="text-white mb-0 small"><small>-{{ round(abs(($sale_prod->price - $sale_prod->sale_price) / $sale_prod->price * 100)) }}%</small></p>
            </div>
            @endif

            
              {{-- // Giải thích sau  --}}
              @if (Carbon\Carbon::parse($sale_prod->created_at)->gte(Carbon\Carbon::now()->subDay(3)))
              <div
              class="bg-info rounded-circle d-flex align-items-center justify-content-center shadow-1-strong me-1 mt-2"
              style="width: 37px; height: 25px;">
              <p  class="text-white mb-0 small"><small>Mới</small></p>
            </div>
            @endif
          </div>
          <div class="text-center" style="width=226px; height=226px">
            <a href="{{ route('productDetail', $sale_prod->id) }}" class="bg-image hover-zoom">
            <img src="{{ Storage::url($sale_prod->image) }} " height="200px" width="250px"
            class="img-top" alt="Laptop"   />
          </a>
          </div>
          
          
          <div class="card-body">
            <div class=" justify-content-between mb-4 mt-2">
              <h5 class="text-center mb-0  text-truncate" title="{{ $prods->name }}" style="max-width:400px">{{ $sale_prod->name }}</h5>

            </div>
            <div class="text-center mb-2">

              <div class="ms-auto text-warning">
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>  
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <i class="fa fa-star"></i>
                <span class="text-dark ms-1" >(23)</span>
            </div>
          </div>
          <div class="mt-5"></div>
          <br>
          <div class="text-center">
            <div class="">
                <h5 class="text-dark mb-3">{{ number_format($sale_prod->sale_price, 0 , ',' , '.') }} đ</h5>
              <h6 class="text-muted mb-0"><del>{{ number_format($sale_prod->price, 0 , ',' , '.') }} đ</del></h6>
            </div>
          </div>

            </div>
            @auth               
                    <a href="{{ route('cart.add',$sale_prod->id) }}" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init>Thêm vào giỏ</a>               
                @else
                    <a  href="#exampleModalToggle1" type="button" class="btn btn-dark btn-rounded mb-3 ms-3 me-3" data-mdb-ripple-init  data-mdb-modal-init>Thêm vào giỏ</a>

                    <div class="modal fade" id="exampleModalToggle1" aria-hidden="true" aria-labelledby="exampleModalToggleLabel1" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title text-center ms-2" id="exampleModalToggleLabel1">Vui lòng đăng nhập để thực hiện chức năng này</h5>
                          </div>
                          <div class="modal-body pb-0">
                            <form class="p-2" action="{{ route('loginPost') }}" method="POST">
                              @if (session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif


                                @if (Session::has('error'))
                                    <div class="alert alert-danger">{{ session::get('error') }}</div>
                                @endif
                              @csrf
                              <!-- Email input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                  <label class="form-label" for="form1Example1">Địa chỉ Email</label>
                                </div>
                                @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>       
                                @enderror
                              </div>
                              
                              <!-- Password input -->
                              <div class="mb-4">
                                <div data-mdb-input-init class="form-outline">
                                  <input type="password" name="password" class="form-control" />
                                  <label class="form-label" for="form1Example2">Password</label>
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
                                    <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
                                    <label class="form-check-label" for="form1Example3"> Remember me </label>
                                  </div>
                                </div>
                            
                                <div class="col">
                                  <!-- Simple link -->
                                  <a href="{{ route('forgotPass') }}">Forgot password?</a>
                                </div>
                              </div>
                            
                              <!-- Submit button -->
                              <div class="d-flex flex-column align-items-center">
                                <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Sign in</button>
                                <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle22" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                                  Đăng kí tại đây
                                </button>
                              </div>
                            
                            </form>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>      
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- Second modal dialog -->
                    <div class="modal fade" id="exampleModalToggle22" aria-hidden="true" aria-labelledby="exampleModalToggleLabel22" tabindex="-1">
                      <div class="modal-dialog modal-dialog-top">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalToggleLabel22">Đăng kí</h5>
                          </div>
                          <div class="modal-body pb-0">

                          <form action="{{ route('registrationPost') }}" method="POST" class="p-2">
                            @csrf
                            <div class=" mb-4">
                              <div data-mdb-input-init class="form-outline ">
                                <input type="text" value="{{ old('username') }}" name="username" class="form-control" />
                                <label class="form-label">Username</label>
                                
                              </div>
                                @error('username')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                                
                              @enderror
                            </div>
                            <div class="mb-4">
                              <div data-mdb-input-init class="form-outline">
                                <input type="email" value="{{ old('email') }}" name="email" class="form-control" />
                                <label class="form-label">Email</label>
                              </div>
                            @error('email')
                                  <div id="textExample1" class="form-text">
                                    <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                  </div>
                                @enderror
                                      
                          </div>
                        
                          <div class="mb-4">
                            <div data-mdb-input-init class="form-outline">
                              <input type="password" name="password" class="form-control" />
                              <label class="form-label">Mật khẩu</label>
                            </div>
                          @error('password')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                    
                        </div>
        
                        <div class="mb-4">
                          <div data-mdb-input-init class="form-outline">
                            <input type="password" name="password_confirmation" class="form-control" />
                            <label class="form-label">Nhập lại mật khẩu</label>
                          </div>
                          @error('password_confirmation')
                                <div id="textExample1" class="form-text">
                                  <div style="color: red; font-display: italic"> *{{ $message }}</div>
                                </div>
                              @enderror
                                  
                        </div>

                        <div class="form-check d-flex justify-content-center mb-4">
                          <input class="form-check-input me-2" type="checkbox" value="" id="form2Example33" checked />
                          <label class="form-check-label" for="form2Example33">
                            I agree to sign up for terms and services
                          </label>
                        </div>

                        <div class="text-center">
                          <p class="mb-2">hoặc đăng kí bằng:</p>
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-facebook-f"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-google"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-twitter"></i>
                          </button>
                      
                          <button data-mdb-ripple-init type="button" class="btn btn-secondary btn-floating mx-1">
                            <i class="fab fa-github"></i>
                          </button>
                    
                      </div>
                      <div class="d-flex flex-column align-items-center mt-3">
                          <button data-mdb-ripple-init type="submit" class="btn btn-primary btn-block">Tạo tài khoản</button>
                          <button type="button" class="btn btn-tertiary pt-3" data-mdb-ripple-init data-mdb-target="#exampleModalToggle1" data-mdb-modal-init data-mdb-dismiss="modal" data-mdb-ripple-init data-mdb-ripple-color="light">
                            Quay lại đăng nhập
                          </button>
                        </div>
                      </form>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>
              @endauth
          </div>
        </div>
            @endforeach
            
          </div>

        </div>


  </section>
  <section class="pt-4 pb-5 w-100" style="background-color: #fbfbfb;">
    <div class="container text-center mt-2 mb-5">
      <h3>Nhận xét</h3>
      <p><i class="fas fa-arrow-right-long me-3 text-info"></i>Cảm nhận của khách hàng về dịch vụ và sản phẩm<i class="fas fa-arrow-lft-long ms-3 text-info"></i></p>
    </div>
  <div class="d-flex justify-content-center">
    <div class="row row-cols-2 g-5">
    <div class="col">
      <div class="card border border-dark" style="max-width: 600px; background-color: #ffffff;">
        <div class="row g-0">
          <div class="col-md-4">
            <img src="{{ asset('storage/image/avatar.jpg') }}" alt="Trendy Pants and Shoes" class="img-fluid rounded-start">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title">Uy tín nhất</h5>
              <p class="card-text">
                This is a wider card with supporting text below as a natural lead-in to additional
                content. This content is a little bit longer.
              </p>
              <p class="card-text mt-1 blockquote-footer">
                Đặng Tiểu Lâm 
              </p>
            </div>
          </div>
        </div>
      </div>    
    </div>
    <div class="col">
      <div class="card border border-dark" style="max-width: 600px;">
        <div class="row g-0">
          <div class="col-md-4">
            <img src="{{ asset('storage/image/avatar.jpg') }}" alt="Trendy Pants and Shoes" class="img-fluid rounded-start">
          </div>
          <div class="col-md-8">
            <div class="card-body">
              <h5 class="card-title">Rất hài lòng</h5>
              <p class="card-text">
                This is a wider card with supporting text below as a natural lead-in to additional
                content. This content is a little bit longer.
              </p>
              <p class="card-text mt-1 blockquote-footer">
                Ngô Thành Hiếu
              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
  </div>
  </section>

  <div class="  bg-image hover-overlay ripple">
    <img src="{{ asset('/storage/image/cropped-2163-490-1313376.png') }}" class="img-fluid " />
  </div>

  {{-- Jumbotron2 --}}
  <div class="container mt-lg-5">
    <h3><strong>Electronics :</strong></h3>
    <p class="mt-3">If you're considering a new laptop, looking for a powerful new car stereo or shopping for a new HDTV, we make it easy to find exactly what you need at a price you can afford. We offer Every Day Low Prices on TVs, laptops, cell phones, tablets and iPads, video games, desktop computers, cameras and camcorders, audio, video and more.</p><br>

    <div class="row py-sm-4 py-3">
      <div class="col-md ">
        <div class="d-flex align-items-center">
          <i class="fas fa-cart-flatbed fa-3x me-3 mb-sm-3 "></i>
          <div class="text-form-footer ml-3">
            <h3>Ship miễn phí</h3>
            <p>on orders over $100</p>
          </div>
      </div>
      </div>
      <div class="col-md ">
        <div class="d-flex align-items-center">
            <i class="fas fa-truck fa-3x me-3 mb-sm-3"></i>
            <div class="text-form-footer ml-3">
              <h3>Vận chuyển nhanh</h3>
              <p>on orders over $100</p>
            </div>
        </div>
        
      </div>
      <div class="col-md">
        <div class="d-flex align-items-center">
          <i class="far fa-handshake fa-3x me-3 mb-sm-3 "></i>
          <div class="text-form-footer ml-3">
            <h3>Lựa chọn hàng đầu</h3>
            <p>on orders over $100</p>
          </div>
      </div>
    </div>
  </div>
  </div>
</main>        
</section>




{{-- js --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{ asset('js/alertify.min.js') }}"> </script>

<script>

  $(document).ready(function(){
       $( ".heartIcon" ).click(function() {
        if($(this).hasClass('far fa-heart fa-lg')) {
            $( this ).removeClass( "far fa-heart fa-lg" );
            $( this ).addClass( "fas fa-heart fa-lg" );
        } else {
            $( this ).removeClass( "fas fa-heart fa-lg" );
            $( this ).addClass( "far fa-heart fa-lg" );
        }

     });
 });

</script>

<style>
  .nav-tabs .nav-link {
      border-radius: 20px;
      font-size: 13.8px;
  }

  .nav-tabs .nav-link:hover {
    background-color: #c2c2c2;
  }

    .nav-tabs .nav-link.active {
      background-color: none;
      color: black;
      border-color: #ffffff;
  }

  .fa-angles-down:hover{
    
  }
</style>



@if (Session::has('warning'))
<script>
  alertify.alert('đăng xuất thành công!!').bringToFront(); 
</script>
@endif


@endsection