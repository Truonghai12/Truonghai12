@extends('Home.layout')

@section('content1')

<section style="background-color: #eeeeee">
    <div class="container py-2">

        <div class="row my-5">
            <div class="col-3">
                <aside>
                    @include('include.sidebar')
                </aside>
            </div>

            <div class="col-9">
                <div class="p-5 text-center bg-body-tertiary mb-5">
                    <h1 class="mb-3 display-4">{{ $category->name }}</h1>
                    <h6 class="mb-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Iste, voluptates sunt adipisci minus quos velit cumque modi pariatur nihil ducimus est praesentium blanditiis, eligendi, accusamus nesciunt tempore. Dolor, beatae mollitia.</h6>
                    <div class="mt-4 d-flex align-items-center justify-content-center" style="height: 36px">
                      <span><a href="{{ route('home') }}" style="color: #27B6D4">Home</a></span>
                      <div class="slash ms-1 me-1"><span>/</span></div>
                      <span><a href="{{ route('category') }}" style="color: #27B6D4">Sản phẩm</a></span>
                      <div class="slash ms-1 me-1"><span>/</span></div>
                      <span><a href="{{ route('category') }}" style="color: #27B6D4">Hãng</a></span>
                      <div class="slash ms-1 me-1"><span>/</span></div>
                      <span>{{ $category->name }}</span>
                    </div>
                  </div>

                <div class="container py-2">
                    <div class="row row-cols-1 row-cols-md-3 g-4">
          
                        @foreach ($products as $prod)
                        <div class="col">
                          <div class="card rounded-8 shadow-0" style="height:530px; width:280px; background-color: white" >
                            <div class="d-flex p-3">
                                <div class="me-auto p-2">
                                    @auth
                                @if ($prod->favorite)
                                  <a data-mdb-tooltip-init title="Bỏ thích" href="{{ route('product.favorite',$prod->id) }}"><i class="heartIcon fas fa-heart fa-lg" style="cursor: pointer"></i></a>  
                                  @else             
                                <a data-mdb-tooltip-init title="Thích" href="{{ route('product.favorite',$prod->id) }}">
                                  <i class="heartIcon far fa-heart fa-lg" style="cursor: pointer"></i>
                                </a>
                                @endif
                              @endauth
                              </div>
                            
                             
                                @if (Carbon\Carbon::parse($prod->created_at)->gte(Carbon\Carbon::now()->subDay(3)))
                                <div
                                class="bg-info rounded-circle mt-2 d-flex align-items-center justify-content-center shadow-1-strong me-1"
                                style="width: 37px; height: 25px;">
                                <p  class="text-white mb-0 small"><small>Mới</small></p>
                              </div>
                              @endif
                
                              @if ($prod->sale_price)
                                  <div
                                  class="bg-warning rounded-circle d-flex align-items-center justify-content-center mt-2 shadow-1-strong"
                                  style="width: 37px; height: 25px;">
                                  <p class="text-white mb-0 small"><small>-{{ round(abs(($prod->price - $prod->sale_price) / $prod->price * 100)) }}%</small></p>
                                </div>
                              @endif
                
                            
                            
                          </div>
                          <div class="text-center" style="width=226px; height=226px">
                            <a href="{{ route('productDetail', $prod->id) }}" class="bg-image hover-zoom">
                            <img src="{{ Storage::url($prod->image) }} " height="176px" width="216px"
                            class="img-top" alt="Laptop"   />
                          </a>
                          </div>
                              
                          <div class="card-body" style="max-height: 215px">
                            <div class=" justify-content-between mt-2" style="height: 38px">
                              <h5 class="text-center mb-0 text-truncate" style="width: 100%" title="{{ $prod->name }}">{{ $prod->name }}</h5>
                
                            </div>
                            
                          <div class="mt-2"></div>
                          <br>
                          <div class="text-center">
                              <div class="">
                                  <h5 class="text-dark mb-3"><strong>{{ number_format($prod->sale_price, 0 , ',' , '.') }} đ</strong></h5>
                                <h6 class="text-muted mb-0"><del><em>{{ number_format($prod->price, 0 , ',' , '.') }} đ</em></del></h6>
                              </div>
                            </div>
                
                            <div class="mt-4 text-center">
                              <span><small>Số lượng: {{ $prod->quantity }}</small></span>
                            </div>
                          </div>
                          @auth               
                                  <a href="{{ route('cart.add',$prod->id) }}" type="button" class="btn btn-dark btn-rounded mt-3 ms-3 me-3" data-mdb-ripple-init>Thêm vào giỏ</a>               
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
    </div>
</section>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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

@endsection

