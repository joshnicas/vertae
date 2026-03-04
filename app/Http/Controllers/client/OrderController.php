<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller

{
    public function index(){

        return view('client.clientpurches');
    }


    public function store(Request $request)
    {
       $order = new Order();
         $order->users_id = Auth::id();
            $order->total_amount = $request->input('total_amount');
            $order->status = $request->input('status');
            $order->save();

        return redirect()->route('order.index')->with('success', 'Order created successfully.');     


    }
}