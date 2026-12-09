<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CartPageController extends Controller
{
    public function index()
    {
        $subtotal = Cart::getSubTotal();

        $couponPercentage = session('coupon_percentage', 0);

        if (Cart::isEmpty()) {
            $subtotal = 0;
            $couponPercentage = 0;
            $discount = 0;
            $total = 0;

            session()->forget(['coupon_code', 'coupon_percentage', 'coupon_discount']);
        } else {
            $discount = ($subtotal * $couponPercentage) / 100;
            $total = $subtotal - $discount;
        }

        return view('frontend.wishlist.view_cart', compact('subtotal', 'total', 'discount'));
    }

    public function getCartProducts()
    {
        $items = Cart::getContent()->sortBy('name')->map(function ($item) {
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

        $isEmpty = Cart::isEmpty();
        if ($isEmpty) {
            session()->forget(['coupon_code', 'coupon_percentage', 'coupon_discount']);
        }

        $subtotal = $isEmpty ? 0 : (float) Cart::getSubTotal();
        $percentage = session('coupon_percentage', 0);
        $discount = ($subtotal * $percentage) / 100;
        $total = $subtotal - $discount;

        return response()->json([
            'status' => 'success',
            'isEmpty' => $isEmpty,
            'subTotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
        ]);
    }
}
