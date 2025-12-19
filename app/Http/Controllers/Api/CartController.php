<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // view all cart items
    public function index(Request $request)
    {
        $items = CartItem::with('product.media')
            ->where('user_id', $request->user()->id)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'product' => [
                        'id' => $item->product->id,
                        'title' => $item->product->getTranslations('title'),
                        'description' => $item->product->getTranslations('description'),
                        'price' => (float) $item->product->price,
                        'image_url' => $item->product->getFirstMediaUrl('image'),
                    ],
                    'line_total' => (float) $item->product->price * $item->quantity,
                ];
            });

        $total = $items->sum('line_total');

        return response()->json([
            'items' => $items,
            'total' => $total,
        ]);
    }

    // add new item to card
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        $item = CartItem::firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $data['product_id'],
        ]);

        $newQty = ($item->exists ? $item->quantity : 0) + $data['quantity'];

        if ($newQty > $product->quantity) {
            return response()->json([
                'message' => 'Not enough stock',
            ], 422);
        }

        $item->quantity = $newQty;
        $item->save();

        return response()->json([
            'message' => 'Added to cart',
            'item' => $item,
        ], 201);
    }

    // update cart item
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($data['quantity'] > $product->quantity) {
            return response()->json([
                'message' => 'Not enough stock',
            ], 422);
        }

        $item = CartItem::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if (!$item) {
            return response()->json([
                'message' => 'Item not found in cart',
            ], 404);
        }

        $item->quantity = $data['quantity'];
        $item->save();

        return response()->json([
            'message' => 'Cart updated',
            'item' => $item,
        ]);
    }

    // delete cart item
    public function destroy(Request $request, Product $product)
    {
        CartItem::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->delete();

        return response()->json([
            'message' => 'Item removed from cart successfully',
        ]);
    }
}
