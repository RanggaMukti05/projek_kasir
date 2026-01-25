<?php

namespace App\Http\Controllers;
use App\Models\menu;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $menu = menu::all();
        return view('customer.dashboard', compact('menu'));
    }

    public function cart()
    {
        return view('customer.cart');
    }
}
