<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // constructor injection - زي ما عملنا بإيدينا في الدرس 6
    public function __construct(private OrderService $orders) {}

    public function store(Request $request)
    {
        $result = $this->orders->place($request->user()->name ?? 'إسلام', 250.0);

        return response()->json(['result' => $result]);
    }
}
