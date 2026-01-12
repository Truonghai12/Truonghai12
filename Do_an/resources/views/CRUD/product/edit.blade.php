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

      <h2 class="text-center mt-lg-5">Sửa sản phẩm</h2><br>
      {{-- <div class="d-grid d-md-flex justify-content-md-end me-lg-5">
        <button type="button" class="btn btn-primary btn-lg" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#createProduct">
          Tạo mới
        </button>

      </div> --}}


      {{-- Modal --}}


      <section class="mb-5 me-5 mt-3 ms-4 rounded-5 " style="background-color: white">
       
        <form action="{{ route('products.update',$product->id) }}" method="POST" class="border rounded-5 p-5" enctype="multipart/form-data">
         @csrf
         @method('PUT')
          <div class="container py-4 mt-4">
            <div class="mb-3">
              <div data-mdb-input-init class="form-outline">
               <input type="text" value="{{ $product->name }}" name="name" class="form-control" />
               <label class="form-label" ><strong>Tên sản phẩm</strong></label>                  
             </div>
             <div id="textExample1" class="form-text">
               Tên chỉ được nhập tối đa 20 chữ
             </div>
           </div>
        
       <div class="row">
         <div class="col">
           <div data-mdb-input-init class="form-outline mb-4">
             <input type="number" value="{{  $product->price }}"  name="price" class="form-control" />
             <label class="form-label" ><strong>Giá gốc</strong></label>
           </div>
         </div>
         <div class="col">
           <div data-mdb-input-init class="form-outline mb-4">
             <input type="number" value="{{  $product->sale_price }}"  name="sale_price" class="form-control" />
             <label class="form-label" ><strong>Giá khuyến mại</strong></label>
           </div>
         </div>
       </div>
     <div class="row">
       <div class="col">
         <div data-mdb-input-init class="form-outline mb-4">
           <input type="number" value="{{ $product->quantity }}"  name="quantity" class="form-control" />
           <label class="form-label"><strong>Số lượng</strong></label>
         </div>
       </div>
       <div class="col">
         <div data-mdb-input-init class="form-outline mb-4">
           <input type="text" name="purpose" value="{{ $product->purpose }}"  class="form-control" />
           <label class="form-label" ><strong>Mục đích</strong></label>
         </div>
       </div>
     </div>
         

        <div data-mdb-input-init class="row mb-3">
          <div class="col-md-4"> <label class="mb-2" ><strong>Tình trạng</strong></label></div>
          <div class="col-md-4">
              <div class="form-check">
                  <input class="form-check-input" value="1" name="status" type="radio" {{ $product->status == 'Mới' ? 'checked' : '' }}/>
                  <label class="form-check-label"><small>Mới</small> </label>
              </div>
          </div>
          <div class="col-md-4">
              <div class="form-check">
                  <input class="form-check-input" name="status" value="0" type="radio" {{ $product->status == 'Cũ' ? 'checked' : '' }}/>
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

         {{-- <div class="input-group mb-3">
          <label class="input-group-text" for="inputGroupFile01"><strong>Ảnh chính</strong></label>
          <input type="file" name="image" class="" id="inputGroupFile01" />          
        </div> --}}
       
       

         <div class="form-outline" data-mdb-input-init>
          <textarea class="form-control" id="textAreaExample" rows="4"></textarea>
          <label class="form-label" for="textAreaExample"><strong>Mô tả</strong></label>
        </div>

        {{-- <div class="container mt-5 text-sm text-gray-600 mb-4">
          <div class="row">    
            <div class="col-3 ">
              <p class="text-center"><strong>Ảnh chính</strong></p>
              <div style="position: relative;" class="ripple d-flex justify-content-center" data-mdb-ripple-color="light">
                 <img class="image w-75"  src="{{ Storage::url($product->image) }}">
                 <a href="#!" alt="Xóa">
                  <div class="hover-overlay">
                    <div class="mask" style="background-color: hsla(0, 0%,98%, 0.2)">
                        <div class="d-flex justify-content-center align-items-center h-100">
                          <div class="fileupload">
                            <input type="file" />
                           <p class="ms-4 text-info mb-0"><i class="fas fa-arrows-rotate fa-2x"></i></p>
                          </div>                     
                    </div>
                    </div>
                  </div>
                </a>
              </div>             
            </div>
            <div class="ms-3 col-1"> <div class="vertical-line"></div></div>
           
            <div class="col-5">
              <p class="text-center"><strong>Ảnh phụ</strong></p>
              <div class="row d-flex justify-content-center">
                @foreach ($product->productImages as $img)
                  <div class="col-4">
                    <div style="position: relative;" class="ripple d-flex justify-content-center" data-mdb-ripple-color="light">
                      <img class="image w-75" src="/storage/images/more/{{ $img->image }}">
                      <a href="#!" alt="Xóa">
                       <div class="hover-overlay">
                         <div class="mask" style="background-color: hsla(0, 0%,98%, 0.2)">
                             <div class="d-flex justify-content-center align-items-center h-100">
                           <p class="text-danger mb-0"><i class="fas fa-circle-minus fa-2x" ></i></p>
                         </div>
                         </div>
                       </div>
                     </a>
                   </div>    
                  </div>
                  
                @endforeach
              </div>
              
            </div>
          </div>
         
        </div> --}}

        <table class="table mt-4">
          <thead>
            <tr class="border">
              <th scope="col" style="text-align:center">Ảnh chính</th>
              <th scope="col" style="text-align:center">Ảnh phụ</th>
              <th scope="col"></th>
            </tr>
          </thead>
          <tbody>
            <tr class="border">
              <td><div style="position: relative;" class="ripple d-flex justify-content-center" data-mdb-ripple-color="light">
                <img class="image w-75"  src="{{ Storage::url($product->image) }}">
                <a href="#!" alt="Xóa">
                 <div class="hover-overlay">
                   <div class="mask" style="background-color: hsla(0, 0%,98%, 0.2)">
                       <div class="d-flex justify-content-center align-items-center h-100">
                         <div class="fileupload">
                           <input type="file" />
                          <p class="ms-4 text-info mb-0"><i class="fas fa-arrows-rotate fa-2x"></i></p>
                         </div>                     
                   </div>
                   </div>
                 </div>
               </a>
             </div> </td>
              <td><div class="row d-flex justify-content-center">
                @foreach ($product->productImages as $img)
                  <div class="col-3">
                    <div style="position: relative;" class="ripple d-flex justify-content-center" data-mdb-ripple-color="light">
                      <img class="image w-75"  src="{{ Storage::url("images/more/{$img->image}") }}">
                      <a href="{{ route('Image.delete',$img->id) }}" alt="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa ảnh?')">
                       <div class="hover-overlay">
                         <div class="mask" style="background-color: hsla(0, 0%,98%, 0.2)">
                             <div class="d-flex justify-content-center align-items-center h-100">
                           <p class="text-danger mb-0"><i class="fas fa-circle-minus fa-2x" ></i></p>
                         </div>
                         </div>
                       </div>
                     </a>
                   </div>    
                  </div>
                  
                 @endforeach
                </div>
              </td>
            </tr>
            <tr class="border">
              <td style="text-align:center">Đổi ảnh chính</td>
              <td>
                <label for="formFileMultiple" class="form-label">Thêm ảnh phụ</label>
                <input class="form-control" name="more_images[]" type="file" id="formFileMultiple" multiple />
              </td>
            </tr>
          </tbody>
        </table>

          </div>
          
          <div class="d-flex justify-content-center pt-2">
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg">Hủy</a>
            <div class="ms-3"></div>
            <button type="submit" class="btn btn-primary btn-lg">Lưu</button>
        </div>
        </form>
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

  .fileupload {
    width: 100px;
    height: 50px;
    position: relative;
    overflow: hidden;
    background: ...; 
}

.fileupload input {
    position: absolute;
    top: 0;
    right: 0; 
    cursor: pointer;
    opacity: 0.0;
    filter: alpha(opacity=0); 
    font-size: 300px; 
    height: 200px;
}

.image {
  opacity: 1;
  display: block;
  width: auto;
  height: 125px;
  transition: .5s ease;
  backface-visibility: hidden;
}

.vertical-line {
  width: 1px; 
  height: 192px; 
  background-color: hsl(0,0%,65.88%); 
  position: relative;  
}

.vertical-line::before {
  content: "";  
  position: absolute; 
  top: -50%;
  left: -50%; 
  transform-origin: top left; 
}

.vertical-line::before {
  transform: rotate(90deg); 
}

</style>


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
@if (Session::has('success'))
    <script>
      alertify.alert()
      .setting({
        'label':'ok',
        'message': 'Xóa ảnh thành công' 
      }).show();
    </script>
@endif

@if (Session::has('error'))
    <script>
      alertify.alert()
      .setting({
        'label':'ok',
        'message': 'Đã xảy ra lỗi' 
      }).show();
    </script>
@endif

@endsection



