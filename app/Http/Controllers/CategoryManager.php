<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryManager extends Controller
{
    // hiển thị
    public function index()
    {
        $Categories = Category::orderBy('id')->paginate(10);

        return view('CRUD.categories.index',compact('Categories'));
    }

    public function create()
    {
        return view('CRUD.categories.create');
    }


     //tạo mới danh mục
    public function store(Request $request)
    {
        // khi lỗi trả về thông báo
        $message = [
            'required' => ':attribute không được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
        ];

        // xác thực tính chính xác dữ liệu nhập vào
        $request->validate([
            'name'=>'required|min:4',
            'status'=>'required',
        ], $message);

        // tạo dữ liệu nhập vào từ phần request
        $Catsdata = Category::create($request->all(),$message);
        if($Catsdata){
            return redirect(route('categories.index'))->with('success','đã tạo danh mục thành công!!');
        }
            return redirect()->back()->with('error','Đã xảy ra lỗi, vui lòng thử lại');
    }

    public function show(Category $category)
    {
        return view('CRUD.categories.show',compact('category'));
    }

    public function edit(Category $category)
    {
        return view('CRUD.categories.edit',compact('category'));
    }

     // cập nhật danh mục
    public function update(Request $request, Category $category)
    {

        // khi lỗi trả về thông báo
        $message = [
            'required' => ':attribute không được bỏ trống',
            'min' => ':attribute phải lớn hơn 4 kí tự',
        ];

        // xác thực tính chính xác dữ liệu nhập vào
        $request->validate([
            'name'=>'required|min:4',
            'status'=>'required',
        ], $message);

        // cập nhật sản phẩm
        $category->update($request->all());
        if($category){
            return redirect(route('categories.index'))->with('success','đã cập nhật danh mục thành công!!');
        }
         return redirect()->back()->with('error','Lỗi');
    }

     // xóa sản phẩm
    public function destroy($id)
    {
        $category = Category::find($id);
        $category->delete();

        return redirect(route('categories.index'))->with('success','đã xóa danh mục thành công!!');
    }

}
