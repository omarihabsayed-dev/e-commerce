<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->simplePaginate(10);

        return view('backend.coupon.index', compact('coupons'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code',
            'discount' => 'required|numeric|min:0',
            'expires_at' => 'required|date|after:today',
            'is_active' => 'boolean',
        ]);

        Coupon::create([
            'code' => strtoupper($validated['code']),
            'discount' => $validated['discount'],
            'expires_at' => $validated['expires_at'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created successfully.');
    }

    public function edit(Coupon $coupon)
    {
        return view('backend.coupon.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code,'.$coupon->id,
            'discount' => 'required|numeric|min:0',
            'expires_at' => 'required|date|after:today',
            'is_active' => 'boolean',
        ]);

        $coupon->update([
            'code' => strtoupper($validated['code']),
            'discount' => $validated['discount'],
            'expires_at' => $validated['expires_at'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated successfully.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon deleted successfully.');
    }
}
