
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
</head>
<body>

{{-- Header  --}}
<header>
    @include('include.header')
</header>

{{-- body --}}
<body>
    <section style="background-color: rgba(231,231,231,0.8)">
        <div class="me-3">
            <div class="row">
                <div class="col-3 ">
                    @include('CRUD.sidebar')
                </div>
        
                <div class="col-9 pb-lg-5">
        
                    <div class="py-12 m-lg-5">
                        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6 text-gray-900 ms-5 mt-5">
                                    <div class="mb-6">
                                        <h2 class="text-lg font-medium text-gray-900">
                                            {{ 'Tên' }}
                                        </h2>
                                
                                        <p class="mt-1 text-sm text-gray-600">
                                            {{ $product->name }}
                                        </p>
                                    </div>
                                    <div class="mb-6">
                                        <h2 class="text-lg font-medium text-gray-900">
                                            {{ 'Giá gốc/Giá khuyến mại' }}
                                        </h2>
                                
                                        <p class="mt-1 text-sm text-gray-600">
                                        {{ $product->price }} / {{ $product->sale_price }}
                                        </p>
                                    </div>
                                    <div class="mb-6">
                                        <h2 class="text-lg font-medium text-gray-900">
                                            {{ 'Ảnh sản phẩm ' }}
                                        </h2>
                                
                                        <p class="mt-1 text-sm text-gray-600">
                                            <img class="w-25" src="{{ Storage::url($product->image) }}" alt="{{ $product->image }}" srcset="">
                                        </p>
                                    </div>
                                    <div class="mb-6">
                                        <h2 class="text-lg font-medium text-gray-900">
                                            {{ 'Được tạo vào' }}
                                        </h2>
                                
                                        <p class="mt-1 text-sm text-gray-600">
                                        {{ $product->created_at }}
                                        </p>
                                    </div>
                                    <div class="mb-6">
                                        <h2 class="text-lg font-medium text-gray-900">
                                            {{ 'Được sửa vào' }}
                                        </h2>
                                
                                        <p class="mt-1 text-sm text-gray-600">
                                        {{ $product->updated_at }}
                                        </p>
                                        <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-3">BACK</a>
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


</body>
</html>



