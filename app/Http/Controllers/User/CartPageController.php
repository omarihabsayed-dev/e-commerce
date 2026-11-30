<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CartPageController extends Controller
{
    public function index()
    {
        return view('frontend.wishlist.view_cart');
    }

    public function getCartProducts()
    {
        $items = Cart::getContent()->map(function ($item) {
            return [
                'rowId' => $item->id,
                'product_id' => $item->attributes->product_id ?? $item->id,
                'name' => $item->name,
                'quantity' => $item->quantity,
                'price' => (float) $item->price,
                'lineTotal' => (float) $item->getPriceSum(),
                'image' => $item->attributes->image ?? null,
                'color' => $item->attributes->color ?? null,
                'size' => $item->attributes->size ?? null,
                'slug' => $item->attributes->slug ?? null,
            ];
        });

        return response()->json([
            'status' => 'success',
            'items' => $items->values(),
            'totalQuantity' => Cart::getTotalQuantity(),
            'subTotal' => (float) Cart::getSubTotal(),
            'total' => (float) Cart::getTotal(),
        ]);
    }

    public function removeCartProduct($rowId)
    {
        Cart::remove($rowId);

        return response()->json([
            'status' => 'success',
            'message' => 'Item removed from cart.',
            'totalQuantity' => Cart::getTotalQuantity(),
            'subTotal' => (float) Cart::getSubTotal(),
            'total' => (float) Cart::getTotal(),
        ]);
    }
}
