<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Division;
use App\Models\Shipping;
use App\Models\State;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Http\Request;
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

    public function checkoutStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'division_id' => 'required|exists:divisions,id',
            'district_id' => 'required|exists:districts,id',
            'state_id' => 'required|exists:states,id',
            'zip_code' => 'nullable|string',
        ]);

        Shipping::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'division_id' => $validated['division_id'],
            'district_id' => $validated['district_id'],
            'state_id' => $validated['state_id'],
            'zip_code' => $validated['zip_code'] ?? null,
        ]);

        return redirect()->route('payment.page')->with('success', 'Shipping address saved. Please proceed to payment.');
    }

    public function paymentPage()
    {
        if (Cart::isEmpty() || ! Shipping::where('user_id', Auth::id())->exists()) {
            return redirect()->route('cart')->with('error', 'Please complete your shipping address first.');
        }
        $cartItems = Cart::getContent();
        $subTotal = Cart::getSubTotal();
        $couponPercentage = session('coupon_percentage', 0);
        $discountAmount = ($subTotal * $couponPercentage) / 100;
        $total = $subTotal - $discountAmount;

        return view('frontend.payment.index', compact('subTotal', 'discountAmount', 'total', 'cartItems'));
    }
}
