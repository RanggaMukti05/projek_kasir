<?php

namespace App\Http\Controllers;
use App\Models\Menu;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $menu = Menu::all();
        return view('customer.dashboard', compact('menu'));
    }

    public function cart()
    {
        return view('customer.cart');
    }
}
