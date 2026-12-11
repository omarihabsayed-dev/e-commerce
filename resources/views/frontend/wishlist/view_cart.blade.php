@extends('frontend.main')
@section('content')
<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li class='active'>My Cart</li>
            </ul>
        </div>
    </div>
</div>

<div class="body-content">
    <div class="container">
        <div class="my-wishlist-page">
            <div class="row">
                <div class="col-md-12">
                    <div class="shopping-cart">
                        <div class="shopping-cart-table">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th colspan="7" class="heading-title">My Cart</th>
                                        </tr>
                                        <tr>
                                            <th class="cart-romove item">Image</th>
                                            <th class="cart-description item">Name</th>
                                            <th class="cart-product-name item">Color</th>
                                            <th class="cart-edit item">Size</th>
                                            <th class="cart-qty item">Quantity</th>
                                            <th class="cart-sub-total item">Subtotal</th>
                                            <th class="cart-total last-item text-center">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody id="cartPage">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COUPON & TOTALS ROW -->
            <div class="row" style="margin-top: 20px;">
                <!-- Left side: Coupon Code -->
                <div class="col-md-6 col-sm-12 estimate-ship-tax">
                    <div class="box" style="padding: 20px; border: 1px solid #eee; background: #fff;">
                        <h4 class="estimate-title" style="margin-bottom: 5px;">Discount Code</h4>
                        <p style="margin-bottom: 15px; color: #888;">Enter your coupon code if you have one..</p>

                        <form id="coupon-form" style="display: flex; gap: 10px;" onsubmit="return false;">
                            @csrf
                            <div class="form-group" style="margin-bottom: 0; flex: 1;">
                                <input type="text" name="code" id="coupon_code"
                                    class="form-control unicase-form-control text-input" placeholder="Your Coupon.."
                                    value="{{ session('coupon_code') }}" {{ session('coupon_code') ? 'disabled' : '' }}>
                            </div>

                            @if(session('coupon_code'))
                            <button type="button" class="btn-upper btn btn-danger"
                                style="margin: 0; white-space: nowrap;" onclick="removeCoupon()">REMOVE</button>
                            @else
                            <button type="button" class="btn-upper btn btn-primary"
                                style="margin: 0; white-space: nowrap;" onclick="applyCoupon()">APPLY</button>
                            @endif
                        </form>
                        @error('code')
                        <span class="text-danger mt-2 d-block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Right side: Totals -->
                <div class="col-md-6 col-sm-12 cart-shopping-total">
                    <div class="box" style="padding: 20px; border: 1px solid #eee; background: #fff;">
                        <table class="table" style="margin-bottom: 0;">
                            <tbody>
                                <tr>
                                    <td style="border: none; padding: 5px 0;">
                                        <strong>Subtotal</strong>
                                    </td>
                                    <td style="border: none; padding: 5px 0; text-align: right;">
                                        <span id="subtotal-display">${{ number_format($subtotal ?? 0, 2) }}</span>
                                    </td>
                                </tr>

                                <tr id="discount-row">
                                    <td style="border: none; padding: 5px 0;">
                                        <strong>Discount (<span id="discount-percent">{{ session('coupon_percentage', 0)
                                                }}</span>%)</strong>
                                    </td>
                                    <td style="border: none; padding: 5px 0; text-align: right; color: #28a745;">
                                        <span id="discount-display">-${{ number_format($discount ?? 0, 2) }}</span>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="border: none; padding: 10px 0 5px 0; border-top: 1px solid #eee;">
                                        <strong>Grand Total</strong>
                                    </td>
                                    <td
                                        style="border: none; padding: 10px 0 5px 0; text-align: right; border-top: 1px solid #eee;">
                                        <strong id="total-display">${{ number_format($total ?? 0, 2) }}</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="mt-3">
                            <a href="{{ route('checkout.create') }}" class="btn btn-primary btn-block"
                                style="width: 100%;">
                                PROCEED TO CHECKOUT
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        @include('frontend.partials.brands')

    </div>
</div>
@endsection