<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','home')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    {{-- css notification --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/alertify.min.css') }}"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/AlertifyJS/1.13.1/css/alertify.min.css">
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
    {{-- icon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- MDB -->
    <link rel="stylesheet" href="{{ asset('css/mdb.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/stepper.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}" /> --}}
  </head>
  <body>
    
    {{-- Header  --}}
    <header>
        @include('include.header')
    </header>

    {{-- body --}}
          @yield('content1')

          {{-- footer  --}}
          

            @include('include.footer')



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="{{ asset('js/mdb.umd.min.js') }}"> </script>
    {{-- <script src="{{ asset('js/alertify.min.js') }}"> </script> --}}
    <script src="{{ asset('js/rating.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/AlertifyJS/1.13.1/alertify.min.js"></script>

    @if (Session::has('success'))
      <script> 
        alertify.success('Đăng nhập thành công !!!');

        </script>
      @endif

      @if (Session::has('favorite-add'))
      <script> 
          alertify.set('notifier','position', 'top-center');
          alertify.success('Đã thêm sản phẩm vào mục yêu thích', 'custom', 2, function(){console.log('dismissed');});

        </script>
      @endif

      @if (Session::has('favorite-delete'))
      <script> 
          alertify.set('notifier','position', 'top-center');
          alertify.warning('Đã xóa sản phẩm khỏi mục yêu thích', 'custom', 2, function(){console.log('dismissed');});

        </script>
      @endif

      @if (Session::has('add-to-cart-success'))
      <script> 
          alertify.set('notifier','position', 'top-center');
          alertify.success('Đã thêm sản phẩm vào giỏ !!', 'custom', 2, function(){console.log('dismissed');});

        </script>
      @endif

      @if (Session::has('order-success'))
      <script> 
          alertify.set('notifier','position', 'top-center');
          alertify.success('Đã xác nhận hóa đơn', 'custom', 2, function(){console.log('dismissed');});
        </script>
      @endif

      @if (Session::has('review-success'))
      <script> 
          alertify.set('notifier','position', 'top-center');
          alertify.success('Cảm ơn quý khách đã đánh giá sản phẩm', 'custom', 2, function(){console.log('dismissed');});
        </script>
      @endif
  </body>

  <style>
  
    a {
      color: inherit;
    }
  </style>

<script>
  var ratings = ["", "Nah", "Chưa tốt", "Bình thường", "Tốt", "Xuất sắc"];

  $('.starrr').starrr({
    change: function(e, value) {
      $('input[name="rating"]').val(value);
    }
  });

  $('.starrr:eq(0)').on('starrr:change', function(e, value){
      if (value) {
        $('.your-choice-was').show();
        $('.choice').text(ratings[value]);
      } else {
        $('.your-choice-was').hide();
      }
    });


</script>
</html>