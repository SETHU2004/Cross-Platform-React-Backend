<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\{Order, OrderItem, Product};
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // ✅ List all orders (with items & products)
    public function index(Request $r)
    {
        $q = Order::with('items.product')->orderBy('id', 'desc');
        if ($r->filled('status')) {
            $q->where('status', $r->status);
        }
        return $q->paginate(20);
    }

    // ✅ Show a single order by ID
    public function show($id)
    {
        return Order::with('items.product')->findOrFail($id);
    }

    // ✅ Place a new order (frontend calls this)
    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.name' => 'string|nullable',
            'items.*.price' => 'numeric|nullable',
            'items.*.quantity' => 'numeric|min:1|nullable',
        ]);

        return DB::transaction(function () use ($request, $data) {
            $order = Order::create([
                'source' => $request->input('source', 'web'),
                'table_code' => $request->input('table_code'),
                'status' => 'pending',
                'total' => 0,
            ]);

            $total = 0;

            foreach ($data['items'] as $it) {
                $product = Product::findOrFail($it['id']); // match frontend's "id"
                $qty = $it['quantity'] ?? 1; // default to 1
                $lineTotal = $product->price * $qty;
                $total += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $product->price,
                ]);
            }

            $order->update(['total' => $total]);
            return Order::with('items.product')->find($order->id);
        });
    }

    // ✅ Update order status (kitchen app calls this)
    public function updateStatus(UpdateOrderStatusRequest $r, $id)
    {
        $o = Order::findOrFail($id);
        $o->update(['status' => $r->validated()['status']]);
        return $o;
    }
}
