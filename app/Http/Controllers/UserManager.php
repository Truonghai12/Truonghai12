<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserManager extends Controller
{

    // hiển thị
    public function customerProf(){
        $customers = User::orderBy('created_at','DESC')->paginate(10);

        return view('CRUD.User.Customer.customer-profile',compact('customers'));
    }

    public function customerDetail($id){
        $customer = User::find($id);

        return view('CRUD.User.Customer.customer-detail')->with('customer',$customer);
    }
}

