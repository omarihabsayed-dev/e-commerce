<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Division;
use App\Models\State;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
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
