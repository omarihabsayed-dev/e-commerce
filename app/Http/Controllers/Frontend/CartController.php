<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\District;
use App\Models\Division;
use App\Models\Product;
use App\Models\State;
use App\Models\Wishlist;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function store(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        $price = ($product->discount_price && $product->discount_price > 0)
            ? $product->discount_price
            : $product->price;

        $rowId = $product->id.'-'.$request->color.'-'.$request->size;

        Cart::add([
            'id' => $rowId,
            'name' => $request->product_name,
            'quantity' => (int) $request->quantity,
            'price' => $price,
            'attributes' => [
                'product_id' => $product->id,
                'image' => $product->thumbnail,
                'size' => $request->size,
                'color' => $request->color,
                'slug' => $product->slug ?? null,
            ],
        ]);

        session()->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Item added to cart.',
            'totalQuantity' => Cart::getTotalQuantity(),
            'subTotal' => Cart::getSubTotal(),
        ]);
    }

    public function miniCart()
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

    public function destroy($rowId)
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

    public function addToWishList(Request $request, $product_id)
    {
        if (Auth::check()) {
            $user_id = Auth::id();
            $exists = Wishlist::where('user_id', $user_id)->where('product_id', $product_id)->exists();
            if ($exists) {
                return response()->json(['status' => 'error', 'message' => 'Already in your wishlist.']);
            }
            Wishlist::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
            ]);

            return response()->json(['status' => 'success', 'message' => 'Added to your wishlist!']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'You need to login first!']);
        }
    }

    public function updateCartQuantity(Request $request, $rowId)
    {
        Cart::update($rowId, [
            'quantity' => [
                'relative' => false,
                'value' => $request->quantity,
            ],
        ]);

        $subtotal = (float) Cart::getSubTotal();
        $couponPercentage = session('coupon_percentage', 0);
        $discount = ($subtotal * $couponPercentage) / 100;
        $total = $subtotal - $discount;

        return response()->json([
            'status' => 'success',
            'subTotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
        ]);
    }

    public function applyCoupon(Request $request)
    {
        $couponCode = $request->input('code');
        $coupon = Coupon::where('code', $couponCode)->first();

        if (! $coupon) {
            return response()->json(['status' => 'error', 'message' => 'Invalid coupon code.']);
        }

        if (! $coupon->is_active || $coupon->expires_at < now()) {
            return response()->json(['status' => 'error', 'message' => 'This coupon is not valid.']);
        }

        $subTotal = Cart::getSubTotal();
        $discountAmount = ($subTotal * $coupon->discount) / 100;

        session([
            'coupon_code' => $couponCode,
            'coupon_percentage' => $coupon->discount,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Coupon applied successfully.',
            'discountAmount' => $discountAmount,
            'newSubTotal' => Cart::getSubTotal() - $discountAmount,
        ]);
    }

    public function removeCoupon()
    {
        session()->forget(['coupon_code', 'coupon_percentage', 'coupon_discount']);

        return response()->json([
            'status' => 'success',
            'message' => 'Coupon removed successfully.',
            'newSubTotal' => Cart::getSubTotal(),
        ]);
    }

    public function checkoutCreate()
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'You need to login first to proceed to checkout.');
        }
        if (Cart::isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty. Please add items to proceed to checkout.');
        }

        $districts = District::all();
        $states = State::all();

        $cartItems = Cart::getContent();
        $subTotal = Cart::getSubTotal();
        $couponPercentage = session('coupon_percentage', 0);
        $discountAmount = ($subTotal * $couponPercentage) / 100;
        $total = $subTotal - $discountAmount;

        $divisions = Division::orderBy('name', 'asc')->get();

        return view('frontend.checkout.index', compact(
            'cartItems',
            'subTotal',
            'discountAmount',
            'total',
            'divisions',
            'districts',
            'states'
        ));
    }
}
