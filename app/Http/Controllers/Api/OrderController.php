<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // add order
    public function store(Request $request)
    {
        $user = $request->user();

        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 422);
        }

        // Validate stock
        foreach ($cartItems as $item) {
            if (!$item->product) {
                return response()->json(['message' => 'Product not found in cart'], 422);
            }
            if ($item->quantity > $item->product->quantity) {
                return response()->json([
                    'message' => 'Insufficient stock for product: ' . $item->product->id
                ], 422);
            }
        }

        $order = DB::transaction(function () use ($user, $cartItems) {

            $order = Order::create([
                'user_id' => $user->id,
                'total'   => 0,
                'status'  => 'pending',
            ]);

            $total = 0;

            foreach ($cartItems as $item) {
                $product  = $item->product;
                $price    = (float) $product->price;
                $qty      = (int) $item->quantity;
                $subtotal = $price * $qty;

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $product->id,
                    'price'      => $price,
                    'quantity'   => $qty,
                    'subtotal'   => $subtotal,
                ]);

                
                $product->decrement('quantity', $qty);

                $total += $subtotal;
            }

            $order->update(['total' => $total]);

            // clear cart
            $user->cartItems()->delete();

            return $order;
        });

       
        $order->load(['items.product']);

        return response()->json([
            'order' => $this->formatOrder($order),
        ], 201);
    }

    // show orders
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->with('items.product')
            ->paginate(10);

       
        $orders->getCollection()->transform(fn($o) => $this->formatOrder($o));

        return response()->json($orders);
    }

    // show order details
    public function show(Request $request, $id)
    {
        $order = Order::where('user_id', $request->user()->id)
            ->with('items.product')
            ->findOrFail($id);

        return response()->json([
            'order' => $this->formatOrder($order),
        ]);
    }

    private function formatOrder(Order $order): array
    {
        return [
            'id'         => $order->id,
            'total'      => (float) $order->total,
            'status'     => $order->status,
            'created_at' => $order->created_at,
            'items'      => $order->items->map(function ($it) {
                return [
                    'product_id' => $it->product_id,
                    'title'      => $it->product?->getTranslations('title') ?? null,
                    'price'      => (float) $it->price,
                    'quantity'   => (int) $it->quantity,
                    'subtotal'   => (float) $it->subtotal,
                ];
            })->values(),
        ];
    }
}
