<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;


class InvoiceController extends Controller
{
     public function show($orderId)
    {
        $order = Order::with([
            'items.product',
            'items.option',
            'items.optionType',
            'transactions',
        ])->findOrFail($orderId);

        return response()->json([
            'success' => true,
            'invoice' => $order,
        ]);
    }
    //
}
