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
    <link href="https://netdna.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css" rel="stylesheet">
    <!-- Google Fonts Roboto -->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap"
    />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.10.2/css/all.css" />
    <!-- MDB -->
    <link rel="stylesheet" href="{{ asset('css/mdb.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/stepper.css') }}">
    <link rel="stylesheet" href="{{ asset('css/star.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}" /> --}} 
  </head>
  <body>
    
    {{-- Header  --}}
    <header>
        @include('include.header')
    </header>

    {{-- body --}}
    <body>
      @yield('content1')
    </body>
          

          {{-- footer  --}}
          
    <div>
       @include('include.footer')
    </div>
           


    <script src="{{ asset('js/mdb.umd.min.js') }}"> </script>
    <script src="{{ asset('js/index2.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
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

    * { box-sizing: border-box; }

    #result {
      display: none; 
      position: absolute;
      z-index: 99;
      top: 100%;
      left: 0;
      right: 0;
      max-height: auto;
    }

    .slash{
    font-size: 23px;
    font-weight: 400;
    margin-top: 3px
  }
  </style>



<script type="text/javascript">

  $(document).ready(function(){
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });
  
        $('.search-bar').on('submit', function(e) {
        var search = $('#search').val();
  
        if(search == ''){
            e.preventDefault();
            alertify.set('notifier','position', 'top-center');
            alertify.warning('Bạn chưa nhập dữ liệu tìm kiêm').dismissOthers();
        }
      });
        
      $('#search').keyup(function(){
          var search = $('#search').val();
          if(search==""){
              $("#memList").html("");
              $('#result').hide();
          }
          else{
              $.get("{{ URL::to('search') }}",{search:search}, function(data){
  
                  $('#memList').empty().html(data);
                  $('#result').show();
              })
          }
      });
  
  });
  
  function onload(event) {


	 var myDataService =  {
		 rate:function(rating) {
				return {then:function (callback) {
					setTimeout(function () {
						callback((Math.random() * 5)); 
					}, 1000); 
				}
			}
		}
	}

	var starRating4 = raterJs( {
		max:5, 
		readOnly:true, 
		rating:ratingAvg, 
		element:document.querySelector("#rater3")
	}); 

	var starRating10 = raterJs( {
		max:5, 
		readOnly:true, 
		rating: 0, 
		element:document.querySelector("#rater9")
	}); 
 
}
  </script>
</html>