@extends('CRUD.layout')

@section('content')


      @if (session('success'))
                  <div class="alert alert-success">{{ session('success') }}</div>
              @endif

      <h2 class="text-center mt-lg-5">Hiện danh mục</h2><br>
      <div class="d-grid d-md-flex justify-content-md-end me-lg-5">
        <a class="btn btn-primary btn-lg ms-lg-5" href="{{ route('products.create') }}" >Tạo mới</a>

      </div>
      <table class="table align-middle mb-0 bg-white ms-5" style="width:92%" >
        <thead class="bg-light">
          <tr>
            <th>Mã sản phẩm</th>
            <th>Tên sản phẩm</th>
            <th>Giá </th>
            <th>Giá khuyến mại</th>
            <th>Tình trạng</th>
            <th>Mã danh mục</th>  
            <th>Mục đích</th>
            <th>Ảnh</th>
            <th></th>
          </tr>
          
        </thead>
        <tbody  class="table-group-divider table-divider-color">
        @foreach ($Products as $product)
          
              <tr>
                  <td>{{ $product->id }}</td>
                  <td>{{ $product->name }}</td>
                  <td>{{ $product->price }}</td>
                  <td>{{ $product->sale_price }}</td>
                  <td>{{ $product->status }}</td>
                  <td>{{ $product->brand_category_id }}</td>
                  <td>{{ $product->purpose }}</td>
                  <td>{{ $product->image }}</td>
                  <td>
                    <form action="{{ route('products.destroy',$product->id) }}" style="width: 80%">
                      <a class="btn btn-outline-success" href="{{ route('products.show',$product->id) }}"><strong>Hiện</strong></a>
                      <a class="btn btn-outline-warning" href="{{ route('products.edit',$product->id) }}"><strong>Sửa</strong></a>
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-outline-danger" type="submit"><strong>Xóa</strong></button>
                    </form>
                  
                  </td>
              </tr>
          </tbody>
        @endforeach
     

      </table>
      <div class="mt-4 ms-4">
        {{ $Products->links() }}
      </div>
      
</div>



@endsection



