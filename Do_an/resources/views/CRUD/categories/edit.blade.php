@extends('crud.layout')

@section('content')
<br>
      
<section class="intro">
  <div class="mask d-flex align-items-center h-100" style="background-color: #D6D6D6;">
    <div class="container">
      <div class="row justify-content-center pt-lg-5 pb-lg-5">
        <form action="{{ route('categories.update',$category->id) }}" method="POST" class="col-12 col-md-8 col-lg-6 col-xl-5 ">
          @csrf
          @method('PUT')
          <div class="card" style="border-radius: 1rem;">
            <div class="card-body p-5 text-center">

              <div class="my-md-5 pb-5">

                <h1 class="fw-bold mb-0">Sửa danh mục</h1>
                <br><br>

                <div class="form-outline mb-4">
                  <label class="form-label"><strong>Tên sản phẩm</strong></label>
                  <input type="text" value="{{ $category->name }}" name="name" class="form-control"  >
                </div>

                <div class="form-outline mb-4">
                  <label class="form-label"><strong>Tình trạng</strong></label>
                  <input type="number" value="{{ $category->status }}" name="status" class="form-control" >
                </div>
<br>
                <div class=" d-grid gap-2 d-md-flex mb-lg-4 justify-content-center"> 
                    <a type="submit" href="{{ route('categories.index') }}" class="btn btn-secondary">Quay về</a>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    
                </div>

              </div>

            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

@endsection
