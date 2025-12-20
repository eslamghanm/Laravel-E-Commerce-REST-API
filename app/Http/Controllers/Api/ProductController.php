<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
// get all data
    public function index(request $request){
$perPage = (int) ($request->query('per_page') ?? $request->query('perPage', 10));
        $perPage= max(1, min($perPage, 100));
        $products= Product::query()->where('quantity', '>', 0)->paginate($perPage)->withQueryString();
        $products->setCollection(
           $products->getCollection()->map(fn($p) => $this->mapProduct($p))
        );

        return response()->json($products);
    }

    // get product by id
    public function show($id){
        $product = Product::findOrFail($id);
        return response()->json($this->mapProduct($product));
    }
    

    private function mapProduct(Product $product){
        return [
            'id' => $product->id,
            'title' => $product->getTranslations('title'),
            'description' => $product->getTranslations('description'),
            'price' => $product->price,
            'quantity'=> $product->quantity,
            'image_url' => $product->getFirstMediaUrl('image') ?: null,
            'created_at' => $product->created_at,
            'updated_at' => $product->updated_at,
        ];
    }

}
