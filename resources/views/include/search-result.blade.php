<ul class="list-group list-group-light list-group-small border border-secondary rounded-6">
  @if(count($products) > 0)
      @foreach($products as $prods)
          <li class=" list-group-item ps-2" id="search-list">
            <a href="{{ route('productDetail',$prods->id) }}">
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                  <img width="40px" height="40px" src="{{ Storage::url($prods->image) }}">
                </div>
                <div class="flex-grow-1 ms-3">
                  <p class="mb-2">{{ $prods->name }}</p>
                  <p class="text-secondary mb-2">{{ number_format($prods->price ,0,',','.')}}</p>
                </div>
              </div>
            </a>
          </li>
      @endforeach
    @else
      <li class="list-group-item ps-2" style="max-width: 500px; background-color: white">No Results Found</li>
  @endif
</ul>

<style>
  #search-list{
    max-width: 500px; 
    background-color: white;
  }

  #search-list:hover{
    background-color: #d7d7d7;
  }
</style>