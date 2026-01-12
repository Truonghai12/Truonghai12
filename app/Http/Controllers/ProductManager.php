<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductManager extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request,Product $product)
    {
        $Products = Product::orderby('id')->paginate(10);
        $categories = Category::orderBy('name','ASC')->select('id','name')->get();

        return view('CRUD.product.index',compact('Products','categories','product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $message = [
            'required' => ':attribute không được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
        ];

        $validated = $request->validate([
            'name'=>'required|min:4|unique:products',
            'price'=>'required|numeric',
            'sale_price'=>'Lte:price',
            'status'=>'required',
            'category_id'=>'required',
            'purpose',
            'quantity'=>'required|integer',
            'image'=>'required|image|mimes:jpeg,png,jpg,gif,webp' // nhập 5 định dạng ảnh
        ], $message);


        //Upload file image

        // nếu có file image thì lưu ảnh vào public/storage/images
        if ($request->hasFile('image')) {            
            $filePath = Storage::disk('public')->put('images', request()->file('image'));
            $validated['image'] = $filePath;
        }
        
        if($product = Product::create($validated,$message)) {
                if ($request->hasFile('more_images')) {
                // nhập nhiều ảnh
                foreach($request->file('more_images') as $file){
                    $file_name = time() . '-product-'. $file->hashName();
                    $file->move(public_path('storage/images/more'), $file_name);
                    ProductImage::create([
                        'image' => $file_name,
                        'product_id' => $product->id
                    ]);
                }           
            }

            return redirect(route('products.index'))->with('success','đã tạo sản phẩm thành công!!');
        }

    }

    // xóa ảnh trong phần more_images
    public function destroyImages(ProductImage $image){
        if($image->delete()){
            $check_img = Storage::path('images/product/more').$image->image ;
                if(file_exists($check_img)){
                    unlink($check_img);
                }
            return redirect(route('products.edit',$image->image))->with('img-deleted-success','Xóa ảnh thành công');
        }

        return redirect()->back()->with('error','Đã xuất hiện lỗi, vui lòng thử lại');

       
        
    }
    

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('CRUD.product.show',compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product, Category $category)
    {
        $categories = Category::orderBy('name','ASC')->select('id','name')->get();

        return view('CRUD.product.edit',compact('product','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $message = [
            'required' => ':attribute không được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
        ];

        $validated = $request->validate([
            'name'=>'required|min:4|unique:products,name,'.$product->id,
            'price'=>'required',
            'sale_price'=>'lte:price',
            'status'=>'required',
            'quantity'=>'required',
            'category_id'=>'required',
            'purpose'=>'min:4',
            'image'=>'image|mimes: jpg, jpeg, png, gif'
        ], $message);
 
        if ($request->hasFile('image')) {
            $filePath = Storage::disk('public')->put('images', request()->file('image'));
            $validated['image'] = $filePath;
        }
    
        if($product->update($validated)) {
            if ($request->hasFile('more_images')) {
                foreach($request->file('more_images') as $file){
                    $file_name = time() . '-product-'. $file->hashName();
                    $file->move(public_path('storage/images/more'), $file_name);
    
                    ProductImage::create([
                        'image' => $file_name,
                        'product_id' => $product->id
                    ]);
                }
            }
        
            return redirect(route('products.edit',$product->id))->with('product-update-success','Đã cập nhật sản phẩm thành công!!');
        // }
        //  return redirect()->back()->with('error','Đã xuát hiện lỗi, vui lòng thử lại');
    }

}

    /**
     * Remove the specified resource from storage.
     */

     // Xóa sản phẩm
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        Storage::disk('public')->delete($product->image);
        
        $delete = $product->delete($id);

        if($delete) {
            session()->flash('notif.success', 'Sản phẩm đã xóa');
            return redirect()->route('products.index');
        }
    }



}