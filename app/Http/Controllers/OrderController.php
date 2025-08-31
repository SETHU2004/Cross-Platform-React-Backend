<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    // GET /orders?status=pending
    public function index(Request $request)
    {
        $status = $request->query('status');

        $orders = OrderItem::when($status, function($query, $status){
            $query->where('status', $status);
        })->with('product')->get();

        return response()->json($orders);
    }

    // POST /orders
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $savedItems = [];
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $orderItem = OrderItem::create([
                'order_id' => 1, // You can generate or use a real order_id if needed
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
                
            ]);
            $savedItems[] = $orderItem;
        }

        return response()->json([
            'message' => 'Order placed successfully',
            'items' => $savedItems
        ], 201);
    }

    // GET /orders/{id}
    public function show($id)
    {
        $items = OrderItem::where('order_id', $id)->with('product')->get();
        return response()->json($items);
    }

    // PUT /orders/{id}/status
    public function updateStatus($id, Request $request)
    {
        $status = $request->status ?? 'completed';

        OrderItem::where('order_id', $id)->update(['status' => $status]);

        return response()->json([
            'message' => "Order {$id} status updated",
            'status' => $status
        ]);
    }
}
