<!doctype html>
<html lang="en" style="height: 100%">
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
   
  </head>

  <body>
    
    <br>
      
    <section class="vh-100 bg-image" style="background-color: gray" >



      <div class="mask d-flex align-items-center h-100 gradient-custom-3">
        <div class="container h-100"> 
          <div class="row d-flex justify-content-center align-items-center h-100 g-5">

            <div class="col-12 col-md-9 col-lg-7 col-xl-6"><br>
              <div class="card" style="border-radius: 15px;">
                <form action="{{ route('products.store') }}" method="POST" class="card-body p-5" enctype="multipart/form-data">
                    @csrf
                  <h2 class="text-uppercase text-center mb-5">Thêm  sản phẩm</h2>
    
                    {{-- lỗi hiển thông báo "flash" --}}
                  @if (session('success'))
                      <div class="alert alert-success">{{ session('success') }}</div>
                  @endif
    
                  @if (session('error'))
                      <div class="alert alert-danger">{{ session('error') }}</div>
                  @endif
    
                    <div class="form-outline mb-4">
                        <label class="form-label" for="form3Example3cg">Tên sản phẩm</label>
                      <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-lg" />
    
                      
                      
                    </div>

                    <div class="form-outline mb-4">
                      <label class="form-label" for="form3Example3cg">Giá sản phẩm</label>
                    <input type="number" name="price" value="{{ old('price') }}" class="form-control form-control-lg" />
  
                    @error('price')
                              <div style="color: red; font-display: italic"> *{{ $message }}</div>
                      @enderror
                  </div>

                  <div class="form-outline mb-4">
                    <label class="form-label" for="form3Example3cg">Giá khuyến mại sản phẩm</label>
                  <input type="number" name="sale_price" value="{{ old('sale_price') }}" class="form-control form-control-lg" />

                  @error('sale_price')
                            <div style="color: red; font-display: italic"> *{{ $message }}</div>
                    @enderror
                </div>

                
                    <div class="form-outline mb-4">
                      <label class="form-label" for="form3Example3cg">Số lượng</label>
                    <input type="number" name="quantity" value="{{ old('quantity') }}" class="form-control form-control-lg" />

                    @error('quantity')
                              <div style="color: red; font-display: italic"> *{{ $message }}</div>
                      @enderror
                  </div>

                    <div class="form-outline mb-4">
                        <label class="form-label" for="form3Example4cg">Tình trạng</label>
    
                      <input type="number" name="status" value="{{ old('status') }}"   class="form-control form-control-lg" />
    
                      @error('status')
                                <div style="color: red; font-display: italic"> *{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-outline mb-4">
                      <label class="form-label" for="form3Example3cg">Mục đích</label>
                    <input type="text" name="purpose" value="{{ old('purpose') }}"    class="form-control form-control-lg" />
  
                    @error('purpose')
                              <div style="color: red; font-display: italic"> *{{ $message }}</div>
                      @enderror
                  </div>

                  <div class="form-outline mb-4">
                    <label class="form-label" for="form3Example4cg">Mã danh mục</label>

                  <input type="number" name="brand_category_id" value="{{ old('brand_category_id') }}"   class="form-control form-control-lg" />

                  @error('brand_category_id')
                            <div style="color: red; font-display: italic"> *{{ $message }}</div>
                    @enderror
                </div>


                    <div class="form-outline mb-4">
                      <label class="form-label" for="form3Example3cg">Ảnh</label>
                    <input type="file" name="image"  class="form-control form-control-lg" />
  
                    @error('image')
                              <div style="color: red; font-display: italic"> *{{ $message }}</div>
                      @enderror
                  </div>
    
    
                    <div class=" d-grid gap-2 d-md-flex mt-lg-4 justify-content-center"> 
                      <a type="submit" href="{{ route('products.index') }}" class="btn btn-lg btn-secondary">Quay về</a>
                      <button type="submit" class="btn btn-lg btn-primary">Tạo mới</button>
                      
                    </div>
                </form>
              </div>
            </div>

         
          </div>
        </div>
      </div>

      
    </section>


  </body>
</html>

