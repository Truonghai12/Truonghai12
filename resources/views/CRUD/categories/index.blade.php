@extends('CRUD.layout')

@section('content')
  
        {{-- lỗi hiển thông báo "flash" --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

      <h2 class="text-center mt-lg-5">Hiện danh mục</h2><br>
      <div class="d-grid d-md-flex justify-content-md-end me-lg-5">
        <button type="button" class="btn btn-primary btn-lg" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#exampleModal">
          Tạo mới
        </button>
      </div>


      {{-- Tạo mới danh mục --}}
      <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <form action="{{ route('categories.store') }}" method="POST" class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Thêm danh mục</h5>
              <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="card-body p-3">
                @csrf

              <div data-mdb-input-init class="form-outline mb-4">
                <input type="text" name="name" class="form-control" />
                <label class="form-label" ><strong>Tên danh mục</strong></label>
              </div>


              <div data-mdb-input-init class=" mb-4">
                <label class="mb-2" ><strong>Tình trạng</strong></label>
                <div class="form-check">
                  <input class="form-check-input"  value="1" name="status" type="radio" checked/>
                  <label class="form-check-label"><small>Còn hàng</small> </label>
                </div>
                
                <!-- Default checked radio -->
                <div class="form-check">
                  <input class="form-check-input" name="status" value="0" type="radio" checked/>
                  <label class="form-check-label" ><small>Hết hàng</small>  </label>
                </div>
              </div>
          
            </div>
            <div class="modal-footer">
              <a type="submit" href="{{ route('categories.index') }}" class="btn btn-lg btn-secondary">Quay về</a>
                  <button type="submit" class="btn btn-lg btn-primary">Tạo mới</button>
                  
            </div>
          </form>
          </div>
        </div>
      </div>
      {{-- <hr class="ms-5 me-5"> --}}



      <section class="mb-5 me-5 mt-3 ms-4 rounded-5 " style="background-color: white" >
       
        <div class="border rounded-5 ">
          <section class="p-4 text-center border-bottom mobile-hidden">
            
            <form action="" method="GET" class="ms-5">
              <div class="row">
                <div class="col-3">
                  <div class="input-group">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control" name="keyword" placeholder="Tra cứu từ khóa..." value="{{ request()->keyword }}">
                  </div>
                </div>   
                <div class="col-3">
                  <select class="form-control" name="status" aria-label="Default select example">
                    <option selected>Tình trạng</option>
                    <option value="1" {{ request()->status == '1' ? 'selected':false }}>Còn hàng</option>
                    <option value="0" {{ request()->status == '0' ? 'selected':false }}>Hết hàng</option>
                  </select>
                </div>
                <div class="col-3">
                  <select class="form-control" name="group_id" aria-label="Default select example">
                    <option selected>Tất cả danh mục</option>
                    <option value="1" {{ request()->status == '1' ? 'selected':false }}>Còn hàng</option>
                    <option value="0" {{ request()->status == '0' ? 'selected':false }}>Hết hàng</option>
                  </select>
                </div>
                <div class="col-2 flex-end">
                  <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
              </div>
            </form>
          </section>
          <section class=" p-4 table-responsive">
            <table class="table align-middle mb-0 bg-white ms-5" style="width:92%" >
              <thead class="bg-light">
                <tr>
                  <th>Id</th>
                  <th>Tên sản phẩm</th>
                  <th>Tình trạng</th>
                  <th></th>
                  <th></th>
                </tr>
                
              </thead>
              <tbody  class="table-group-divider table-divider-color">
              @foreach ($Categories as $category)
                
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{!! $category->status == 0 ? '<p class="status-0">Hết hàng</p>' : '<p class="status-1">Còn hàng</p>' !!}</td>
                        <td>
                          <form class="d-flex justify-content-center" action="{{ route('categories.destroy',$category->id) }}" method="POST" style="width: 80%">
                            <a class="btn btn-outline-success" href="{{ route('categories.show',$category->id) }}"><strong>Hiện</strong></a>
                            <a class="btn btn-outline-warning" href="{{ route('categories.edit',$category->id) }}"><strong>Sửa</strong></a>
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger" type="submit"><strong>Xóa</strong></button>
                          </form>
                        
                        </td>
                        <td > <a class="style-unlisted" href="#">Chi tiết sản phẩm</a></td>
                    </tr>
                </tbody>
              @endforeach
          

            </table>
            <div class="mt-4 ms-4">
              {{-- phân trang --}}
              {{ $Categories->links() }} 
            </div>
      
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
</style>

@endsection



