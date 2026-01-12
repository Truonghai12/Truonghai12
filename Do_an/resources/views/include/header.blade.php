<!--Main Navigation-->
    <!-- Jumbotron -->
    <nav style="height:70px" class="navbar navbar-expand-lg navbar-light bg-body-tertiary justify-content-center border-bottom">
      <!-- Container wrapper -->
      <div class="container justify-content-md-between " style="max-width: 1320px">
        <!-- Toggle button -->
    
        <!-- Collapsible wrapper -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <!-- Navbar brand -->
          <a class="navbar-brand mt-2 mt-lg-0" href="{{ route('home') }}">
            <img
              src="https://mdbcdn.b-cdn.net/img/logo/mdb-transaprent-noshadows.webp"
              height="15"
              alt="MDB Logo"
              loading="lazy"
            />
          </a>
          <!-- Left links -->
          <ul class="navbar-nav mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="{{ route('home') }}"><i class="fas fa-house me-1 mb-1"></i> Trang chủ</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="fab fa-redhat me-1 mb-1"></i> Hệ thống</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="fas fa-headset me-1 mb-1"></i> Hotline</a>
            </li>
          </ul>
          <!-- Left links -->

          <div class="input-group text-center" style="width: 550px; margin-left: 100px">
            <button class="btn btn-dark dropdown-toggle shadow-0" type="button" data-mdb-toggle="dropdown" aria-expanded="false" style="padding-bottom: 0.4rem;">
              All
            </button>
            <ul class="dropdown-menu dropdown-menu-dark fa-ul">
              <li>
                <a class="dropdown-item" href="#"><span class="fa-li pe-2"><i class="fas fa-search"></i></span>All</a>
              </li>
              <li>
                <a class="dropdown-item" href="#"><span class="fa-li pe-2"><i class="fas fa-film"></i></span>Titles</a>
              </li>
              <li>
                <a class="dropdown-item" href="#"><span class="fa-li pe-2"><i class="fas fa-tv"></i></span>TV
                  Episodes</a>
              </li>
              <li>
                <a class="dropdown-item" href="#"><span class="fa-li pe-2"><i class="fas fa-user-friends"></i></span>Celebs</a>
              </li>
              <li>
                <a class="dropdown-item" href="#"><span class="fa-li pe-2"><i class="fas fa-building"></i></span>Companies</a>
              </li>
              <li>
                <a class="dropdown-item" href="#"><span class="fa-li pe-2"><i class="fas fa-key"></i></span>Keywords</a>
              </li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li>
                <a class="dropdown-item" href="#"><span class="fa-li pe-2"><i class="fas fa-search-plus"></i></span>Advanced
                  search<i class="fas fa-chevron-right ps-2"></i></a>
              </li>
            </ul>
            <input type="search" class="form-control" placeholder="Search" aria-label="Search" autocompleted="">
          </div>
        </div>
        <!-- Collapsible wrapper -->
    
        <!-- Right elements -->


        @auth

        <div class="d-flex align-items-center">
          <!-- Cart -->
          <a data-mdb-tooltip-init data-mdb-placement="left" title="Có {{ $totalQuantity }} sản phẩm trong giỏ hàng" class="text-reset me-3" href="{{ route('cart.index') }}">
            <i class="fas fa-shopping-cart fa-lg"></i>
            <span class="badge rounded-pill badge-notification bg-danger">{{ $totalQuantity }}</span>
          </a>
    
          <!-- Notifications -->
          <div class="dropdown">
            <a
              data-mdb-dropdown-init
              class="text-reset me-3 dropdown-toggle hidden-arrow"
              href="#"
              id="navbarDropdownMenuLink"
              role="button"
              aria-expanded="false"
            >
              <i class="fas fa-bell fa-lg"></i>
              <span class="badge rounded-pill badge-notification bg-danger">1</span>
            </a>
            <ul
              class="dropdown-menu dropdown-menu-end"
              aria-labelledby="navbarDropdownMenuLink"
            >
              <li>
                <a class="dropdown-item" href="#">Some news</a>
              </li>
              <li>
                <a class="dropdown-item" href="#">Another news</a>
              </li>
              <li>
                <a class="dropdown-item" href="#">Something else here</a>
              </li>
            </ul>
          </div>
          <!-- Avatar -->
          <div class="dropdown">
            <a
              
              data-mdb-dropdown-init
              class="dropdown-toggle d-flex align-items-center hidden-arrow"
              href="#"
              id="navbarDropdownMenuAvatar"
              role="button"
            >
              
              <i  class="fas fa-circle-user fa-lg" style="width: 20px, height: 20px"></i>  
            </a>
        
           <ul
             class="dropdown-menu dropdown-menu-end"
             aria-labelledby="navbarDropdownMenuAvatar"
           >
             <li>
               <a style="font-size: 16px; height: 38px" class="dropdown-item"data-mdb-ripple-init data-mdb-tooltip-init data-mdb-placement="left" title="Xem thông tin cá nhân" href="{{ route('User.Profile') }}"><strong>{{ Auth::user()->username }}</strong></a>
             </li>
             <li><hr class="dropdown-divider m-1" /></li>
             @auth
                 @if (Auth::user()->role == '1')
                 <li>
                   <a class="dropdown-item" href="{{ route('categories.index') }}">Quản lí danh mục</a>
                 </li>
                 @endif
             @endauth
             <li>
              <a class="dropdown-item" href="{{ route('favorited') }}">Sản phẩm yêu thích</a>
            </li>
            <li>
              <a class="dropdown-item" href="{{ route('order.checkoutHistory') }}">Lịch sử đơn hàng</a>
            </li>
             <li>
               <a class="dropdown-item" href="#">Cài đặt</a>
             </li>
             <li><hr class="dropdown-divider m-1" /></li>
             <li>
               <a class="dropdown-item" href="{{ route('logout') }}">Đăng xuất</a>
             </li>
           </ul>

           @else
           
           <div class="d-flex flex-row">
            <div class="p-2">
              <a class="nav-link" href="{{ route('login') }}">Đăng nhập</a>
            </div>
            <div class="p-2">
              <a class="nav-link" href="{{ route('registration') }}">Đăng kí</a>
            </div>
          </div>

           @endauth 
          </div>
        </div>
        <!-- Right elements -->
      </div>
      <!-- Container wrapper -->
    </nav>
    <!-- Jumbotron -->
  
    <!-- Navbar -->
    <nav class=" navbar navbar-expand-lg navbar-light bg-white">
      <!-- Container wrapper -->
      <div class="container justify-content-center justify-content-md-between" style="max-width: 1320px">
        <!-- Left links -->
        <ul class="navbar-nav flex-row">
          <li class="nav-item me-2 me-lg-0">
            <div class="dropdown">
              <a data-mdb-dropdown-init
              id="dropdownMenuButton"
              data-mdb-toggle="dropdown"
              aria-expanded="false" 
              class="nav-link dropdown-toggle d-flex align-items-center hidden-arrow" 
              href="{{ route('category') }}"
              class="btn shadow-0 p-0 me-3" 
              aria-controls="#sidenav-1" 
              aria-haspopup="true">
                <i class="fas fa-bars me-1 mb-1"></i>
                <span> Danh mục</span>
            </a>

            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
              <li><a class="dropdown-item" href="{{ route('category') }}"><strong>Tất cả danh mục</strong> </a></li>
              <li><a class="dropdown-item" href="#">Hãng laptop  &raquo;</a>
                <ul style="margin-left:1px" class=" dropdown-menu dropdown-submenu">
                  @foreach ($categories as $cat)
                     <li>
                    <a class="dropdown-item" href="{{ route('categories_products',$cat->id) }}">{{ $cat->name }}</a>
                  </li> 
                  @endforeach                 
                  
                </ul>
              <li><a class="dropdown-item" href="#">Mục đích</a></li>
              <li><a class="dropdown-item" href="{{ route('categories_products_new') }}">Mới nhất</a></li>
              <li><a class="dropdown-item" href="#">Ưu đãi lớn</a></li>
              <li><a class="dropdown-item" href="#">Được đề xuất</a></li>
              <li><a class="dropdown-item" href="#">Xem thêm</a></li>
            </ul>
            </div>
            
          </li>
          <li class="nav-item me-2 me-lg-0 d-none d-md-inline-block" >
            <a href="{{ route('categories_products_new') }}" class="nav-link">
              <i class="fas fa-plus me-1 mb-1"></i>
              Mới nhất
          </a>
        </li>
          <li class="nav-item me-2 me-lg-0 d-none d-md-inline-block" >
            <a href="{{ route('categories_products_sale') }}" class="nav-link">
              <i class="fab fa-salesforce me-1 mb-1"></i>
              Ưu đãi
          </a>
        </li>
          {{-- <li class="nav-item me-2 me-lg-0 d-none d-md-inline-block" >
              <a href="{{ route('category') }}" class="nav-link">
                <i class="fas fa-diagram-project me-1 mb-1"></i>
                Mục đích
            </a>
          </li> --}}
          <li class="nav-item me-2 me-lg-0 d-none d-md-inline-block">
            <a class="nav-link" href="#">Blog</a>
          </li>
          <li class="nav-item me-2 me-lg-0 d-none d-md-inline-block">
            <a class="nav-link" href="#">About us</a>
          </li>
          
          
        </ul>
        <!-- Left links -->

        <a href="{{ route('favorited') }}">
          <button class="btn btn-outline-danger" data-mdb-ripple-color="dark" type="button">
            <i class="fas fa-heart fa-lg me-2 pb-1"></i>Wishlist<span class="ms-1">({{ $totalFavorite ?? '0' }})</span>
          </button>
        </a>
        
      </div>
      
      <!-- Container wrapper -->
    </nav>

    <style>
      .dropdown:hover>.dropdown-menu {
        display: block;
      }

      .dropdown>.dropdown-toggle:active {
        /*Without this, clicking will make it sticky*/
          pointer-events: none;
      }

      .dropdown-menu li {
        position: relative;
        }
      .dropdown-menu .dropdown-submenu {
        display: none;
        position: absolute;
        left: 100%;
        top: -7px;
        }
     .dropdown-menu .dropdown-submenu-left {
        right: 100%;
        left: auto;
        }
      .dropdown-menu > li:hover > .dropdown-submenu {
        display: block;
        }
    </style>
  
  <!--Main Navigation-->
