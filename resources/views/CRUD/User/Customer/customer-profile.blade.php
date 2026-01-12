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
                  <th>Tên</th>
                  <th>Liên hệ</th>
                  <th>Vai trò</th>
                  <th></th>
                </tr>
                
              </thead>
              <tbody  class="table-group-divider table-divider-color">
              @foreach ($customers as $customer)
                
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <img
                          src="https://mdbootstrap.com/img/new/avatars/8.jpg" 
                          alt=""
                          style="width: 45px; height: 45px"
                          class="rounded-circle"
                          />
                      <div class="ms-3">
                        <p class="fw-bold mb-1">{{ $customer->username }}</p>
                        <p class="text-muted mb-0">{{ $customer->userDetail->last_name ?? '' }} {{ $customer->userDetail->first_name ?? ''}}</p>
                      </div>
                    </div>
                  </td>
                  <td>
                    <p class="fw-normal mb-1">{{ $customer->email }}</p>
                    <p class="text-muted mb-0">{{ $customer->userDetail->phone ?? 'Chưa có' }}</p>
                  </td>
                  <td>
                    @if ($customer->role == 1)
                      <span class="badge badge-danger rounded-pill d-inline">Admin</span>
                    @endif
                    @if ($customer->role == 0)
                    <span class="badge badge-success rounded-pill d-inline">Khách hàng</span>
                  @endif
                    
                  </td>
                  <td>
                    <a type="button" href="{{ route('Customer.detail',$customer->id) }}" class="btn btn-link btn-sm btn-rounded">
                      Chi tiết khách hàng
                    </a>
                  </td>
                </tr>
              </tbody>
              @endforeach
          

            </table>
            <div class="mt-4 ms-4">
              {{ $customers->links() }}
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



