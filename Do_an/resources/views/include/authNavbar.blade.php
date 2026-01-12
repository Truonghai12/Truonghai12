<nav class="navbar navbar-expand-lg navbar-light bg-body-tertiary justify-content-center border-bottom">
  <!-- Container wrapper -->
  <div class="container justify-content-center justify-content-md-between ">
    <!-- Toggle button -->

    <!-- Collapsible wrapper -->
    <div class=" collapse navbar-collapse" id="navbarSupportedContent">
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
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('home') }}"> Trang chủ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Hệ thống</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Hotline</a>
        </li>
      </ul>
      <!-- Left links -->
    </div>
    <!-- Collapsible wrapper -->

    <!-- Right elements -->

    @auth

    <div class="d-flex align-items-center">
      <!-- Cart -->
      <a class="text-reset me-3" href="#">
        <i class="fas fa-shopping-cart fa-lg"></i>
        <span class="badge rounded-pill badge-notification bg-danger">1</span>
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
          aria-expanded="false"
        >
          
          <i  class="fas fa-circle-user fa-lg" style="width: 20px, height: 20px"></i>  
        </a>
    
       <ul
         class="dropdown-menu dropdown-menu-end"
         aria-labelledby="navbarDropdownMenuAvatar"
       >
         <li>
           <a class="dropdown-item" href="">Thông tin của tôi</a>
         </li>
         @auth
             @if (Auth::user()->role == '1')
             <li>
               <a class="dropdown-item" href="{{ route('categories.index') }}">Quản lí danh mục</a>
             </li>
             @endif
         @endauth
         <li>
           <a class="dropdown-item" href="#">Cài đặt</a>
         </li>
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