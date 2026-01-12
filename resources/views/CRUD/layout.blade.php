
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
    <div class="me-3">
          <div class="row">
              <div class="col-2 ">
              
                @include('CRUD.sidebar')
                
              </div>

              <div class="col-10 ">
                    @yield('content')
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

 {{-- Hiển thị thông báo --}}
  @if (Session::has('img-deleted-success'))
      <script>
        alertify.confirm().set('message', 'Đã xóa ảnh thành công').show(); 
      </script>
  @endif

  @if (Session::has('product-update-success'))
      <script>
         alertify.confirm().set('message', 'Đã cập nhật sản phẩm thành công').show(); 
      </script>
  @endif
  
</html>

