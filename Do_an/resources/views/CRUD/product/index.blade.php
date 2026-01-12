@extends('CRUD.layout')

@section('content')


      @if (session('success'))
          <script>
            alertify.set('notifier','position', 'top-center');
            alertify.success('Thêm mới sản phẩm thành công');
          </script>
      @endif
      
      @if (session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
      @endif

      @if ($errors->any())
      <strong>Có lỗi</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li class="alert alert-danger">{{ $error }}</li>
         @endforeach
      </ul>
          
      @endif

      <h2 class="text-center mt-lg-5">Hiện danh mục</h2><br>
      <div class="d-grid d-md-flex justify-content-md-end me-lg-5">
        <button type="button" class="btn btn-primary btn-lg" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#createProduct">
          Tạo mới
        </button>

      </div>


      {{-- Modal --}}
        {{-- Tạo mới sản phẩm --}}
        <div class="modal fade" id="createProduct" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-side modal-top-right modal-lg modal-dialog-scrollable ">
            <form action="{{ route('products.store') }}" method="POST" class="modal-content" enctype="multipart/form-data">
              @csrf
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Thêm sản phẩm</h5>
                <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="card-body ps-3 pe-3">
                  <div class="mb-3">
                     <div data-mdb-input-init class="form-outline">
                      <input type="text" name="name" class="form-control" />
                      <label class="form-label" ><strong>Tên sản phẩm</strong></label>                  
                    </div>
                    <div id="textExample1" class="form-text">
                      Tên chỉ được nhập tối đa 20 chữ
                    </div>
                  </div>
               
              <div class="row">
                <div class="col">
                  <div data-mdb-input-init class="form-outline mb-4">
                    <input type="number" name="price" class="form-control" />
                    <label class="form-label" ><strong>Giá gốc</strong></label>
                  </div>
                </div>
                <div class="col">
                  <div data-mdb-input-init class="form-outline mb-4">
                    <input type="number" name="sale_price" class="form-control" />
                    <label class="form-label" ><strong>Giá khuyến mại</strong></label>
                  </div>
                </div>
              </div>
            <div class="row">
              <div class="col">
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="number" name="quantity" class="form-control" />
                  <label class="form-label"><strong>Số lượng</strong></label>
                </div>
              </div>
              <div class="col">
                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" name="purpose" class="form-control" />
                  <label class="form-label" ><strong>Mục đích</strong></label>
                </div>
              </div>
            </div>
                
  
                <div  data-mdb-input-init class="row mb-4">
                  <div class="col-md-4"> <label class="mb-2" ><strong>Tình trạng</strong></label></div>
                 
                  <div class="col-md-4">
                      <div class="form-check">
                      <input class="form-check-input"  value="1" name="status" type="radio" checked/>
                      <label class="form-check-label"><small>Mới</small> </label>
                    </div>
                  </div>
                  <div class="col-md-4">
                      <div class="form-check">
                      <input class="form-check-input" name="status" value="0" type="radio" checked/>
                      <label class="form-check-label" ><small>Cũ</small>  </label>
                    </div>
                  </div>
                </div>

                <div class="mb-4">
                  <select class="form-control" name="category_id" aria-label="Default select example">
                    <option value="0"><strong>Danh mục</strong></option>
                    @foreach ($categories as $cat)
                      <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach 
                    <span class="select-arrow"></span>
                  </select>
                </div>

                <div data-mdb-input-init class="mb-4">
                  <label class="mb-2" ><strong>Ảnh chính</strong></label>
                  <input class="form-control" name="image" type="file"  />
                </div>

                <div data-mdb-input-init class="mb-4">
                  <label class="mb-2" ><strong>Thêm ảnh phụ</strong></label>
                  <input class="form-control" name="more_images[]" type="file" id="files" multiple />
                  <output id="list"></output>
                </div>
                  
            
              <div class="modal-footer">
                <a  data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close" class="btn btn-lg btn-secondary">Hủy</a>
                    <button type="submit" class="btn btn-lg btn-primary">Tạo mới</button>
                    
              </div>
            </form>
            </div>
          </div>      
        </div>
      </div>


      <section class="mb-5 me-5 mt-3 ms-4 rounded-5 " style="background-color: white">
       
        <div class="border rounded-5 ">
          <section class="p-4 text-center border-bottom mobile-hidden" >
            
            <form action="" method="GET" class="ms-5">
              <div class="row">
                <div class="col-2">
                  <div class="input-group">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control" name="keyword" placeholder="Tra cứu từ khóa..." value="{{ request()->keyword }}">
                  </div>
                </div>
                
                <div class="col-2">
                  <select class="form-control" name="status" aria-label="Default select example">
                    <option selected>Tình trạng</option>
                    <option value="1" {{ request()->status == '1' ? 'selected':false }}>Còn hàng</option>
                    <option value="0" {{ request()->status == '0' ? 'selected':false }}>Hết hàng</option>
                  </select>
                </div>
                <div class="col-2">
                  <select class="form-control" name="group_id" aria-label="Default select example">
                    <option value="0">Danh mục</option>
                    @if (!empty(getAllCategories()))
                        @foreach (getAllCategories() as $item)
                            <option value="{{ $item->id }} " {{ request('group_id') == $item->id ? 'selected':false }}>{{ $item->name }}</option>
                        @endforeach
                    @endif
                  </select>
                </div>
                <div class="col-2 flex-end">
                  <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
              </div>
            </form>
          </section>
          <section class=" p-4 table-responsive">
            <section class=" p-4 table-responsive">
              <table class="table align-middle mb-0 bg-white ms-5" style="width: 94%" >
                <thead class="bg-light">
                  <tr>
                    <th>Mã sản phẩm</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá </th>
                    <th>Giá khuyến mại</th>
                    <th>Số lượng</th>
                    <th>Tình trạng</th> 
                    <th>Mã danh mục</th>  
                    <th>Ảnh</th>
                    <th></th>
                  </tr>
                  
                </thead>
                <tbody  class="table-group-divider table-divider-color">
                  @foreach ($Products as $product)
                  
                  <tr>
                      <td>{{ $product->id }}</td>
                      <td><strong>{{ $product->name }}</strong></td>
                      <td>{{ $product->price }}</td>
                      <td>{{ $product->sale_price }}</td>
                      <td>{{ $product->quantity }}</td>
                      <td><em>{{ $product->status }}</em></td>
                      <td>{{ $product->category->name }}</td>
                      <td ><img src="{{ asset('storage/'. $product->image) }}" width="120px" height="85px" ></td>
                      <td>
                        <form action="{{ route('products.destroy',$product->id) }}" method="POST" style="width: 90%" >
                          <a title="Hiện sản phẩm" class="btn btn-outline-success" href="{{ route('products.show',$product->id) }}"> <i class="fas fa-circle-info fa-lg"></i></a>
                          <a title="Sửa sản phẩm" class="btn btn-outline-warning" href="{{ route('products.edit',$product->id) }}"><i class="fas fa-pen-to-square fa-lg"></i></a>
                          @csrf
                          @method('DELETE')
                          <button onclick="return confirm('Are you sure want to delete?')" title="Xóa sản phẩm" class="btn btn-outline-danger" type="submit"><i class="fas fa-circle-minus fa-lg"></i></button>
                        </form>
                      
                      </td>
                  </tr>
              </tbody>
            @endforeach
             <p style="color: red"></p>
        
              </table>
            </section>
      {{ $Products->links() }}
          </section>
          
        </div>
      </section>
     
     
      
</div>

<style>
  .status-0 {
    color: red;
    margin: 0;
  }

  .status-1 {
    color: green;
    margin: 0;
   
  }

  .btn-outline-success, .btn-outline-danger, .btn-outline-warning, .btn-outline-info{
    padding: 6px 12px 5px 12px;
  }
</style>

{{-- <script>

    function handleFileSelect (evt) {
  // Loop through the FileList and render image files as thumbnails.
      for (const file of evt.target.files) {
    
        // Render thumbnail.
        const span = document.createElement('span')
        const src = URL.createObjectURL(file)
        span.innerHTML = 
          `<img style="height: 75px; border: 1px solid #000; border-radius: 5px;  border-color: rgb(190,190,190); padding: 5px; margin: 7px"` + 
          `src="${src}" title="${escape(file.name)}">` + 
          `<button style="position: absolute; top: 0; right: 0;" onclick="removeImage(this)">X</button>` +
        `</div>`;

        document.getElementById('list').insertBefore(span, null)
      }

      function removeImage(button) {
        button.parentElement.remove();
}

  }

  document.getElementById('files').addEventListener('change', handleFileSelect, false);

</script> --}}

<script>
  function handleFileSelect(evt) {
  for (const file of evt.target.files) {
    const span = document.createElement('span');
    const src = URL.createObjectURL(file);
    span.innerHTML = 
      `<div style="display: inline-block; position: relative;">` +
      `<img style="height: 75px; border: 1px solid #000; border-radius: 5px;  border-color: rgb(190,190,190); padding: 5px; margin: 7px"` + 
      `src="${src}" title="${escape(file.name)}">` +
      `<button style="position: absolute; top: 0; right: 0; padding: 0.5px" onclick="removeImage(this)">x</button>` +
      `</div>`;
    document.getElementById('list').insertBefore(span, null);
  }
}

function removeImage(button) {
  button.parentElement.remove();
}

document.getElementById('files').addEventListener('change', handleFileSelect, false);

</script>


@endsection



