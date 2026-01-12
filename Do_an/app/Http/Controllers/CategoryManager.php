<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryManager extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Categories = Category::orderBy('id')->paginate(10);

        return view('CRUD.categories.index',compact('Categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('CRUD.categories.create');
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

        $request->validate([
            'name'=>'required|min:4',
            'status'=>'required',
        ], $message);

        $Catsdata = Category::create($request->all(),$message);
        if($Catsdata){
            return redirect(route('categories.index'))->with('success','đã tạo danh mục thành công!!');
        }
            return redirect()->back()->with('error','Đã xảy ra lỗi, vui lòng thử lại');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('CRUD.categories.show',compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('CRUD.categories.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $message = [
            'required' => ':attribute không được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
        ];

        $request->validate([
            'name'=>'required|min:4',
            'status'=>'required',
        ], $message);

        $category->update($request->all());
        if($category){
            return redirect(route('categories.index'))->with('success','đã cập nhật danh mục thành công!!');
        }
         return redirect()->back()->with('error','Lỗi');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Category::find($id);
        $category->delete();

        return redirect(route('categories.index'))->with('success','đã xóa danh mục thành công!!');
    }

    public function categories($id){
        $category = Category::find($id);

        $cats = Category::orderby('id','ASC')->get();
        $products = Product::where('brand_category_id', $category->id)->get();

        return view('CRUD.categories.prods_cats',compact('cats','products','category'));
    }
}
