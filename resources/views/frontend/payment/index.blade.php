@extends('frontend.main')
@section('content')
<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li><a href="{{ route('checkout.create') }}">Checkout</a></li>
                <li class='active'>Payment</li>
            </ul>
        </div>
    </div>
</div>

<div class="body-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="box" style="padding: 20px; border: 1px solid #eee; background: #fff; margin-bottom: 20px;">
                    <h4>Payment Method</h4>
                    <hr>

                    <form id="paymentForm" method="POST" action="">
                        @csrf

                        <div class="form-check"
                            style="margin-bottom: 20px; padding: 15px; border: 1px solid #eee; border-radius: 5px;">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod"
                                checked>
                            <label class="form-check-label" for="cod"
                                style="margin-left: 10px; font-weight: 600; width: 100%; cursor: pointer;">
                                <i class="fa fa-money text-success"></i> Cash on Delivery
                                <p style="font-size: 12px; color: #888; margin: 0; font-weight: normal;">Pay when you
                                    receive the order.</p>
                            </label>
                        </div>

                        <div class="form-check"
                            style="margin-bottom: 20px; padding: 15px; border: 1px solid #eee; border-radius: 5px;">
                            <input class="form-check-input" type="radio" name="payment_method" id="card" value="card">
                            <label class="form-check-label" for="card"
                                style="margin-left: 10px; font-weight: 600; width: 100%; cursor: pointer;">
                                <i class="fa fa-credit-card text-primary"></i> Credit / Debit Card
                                <p style="font-size: 12px; color: #888; margin: 0; font-weight: normal;">Secure payment
                                    via Stripe.</p>
                            </label>
                        </div>

                        <div id="card-details"
                            style="display: none; padding: 20px; background: #f9f9f9; border-radius: 5px; margin-bottom: 20px;">
                            <div class="form-group">
                                <label>Card Number</label>
                                <input type="text" name="card_number" class="form-control"
                                    placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Expiry Date</label>
                                        <input type="text" name="card_expiry" class="form-control" placeholder="MM/YY">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>CVV</label>
                                        <input type="text" name="card_cvv" class="form-control" placeholder="123">
                                    </div>
                                </div>
                            </div>
                            <p style="font-size: 12px; color: #888;"><i class="fa fa-lock"></i> Your payment information
                                is encrypted and secure.</p>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block btn-lg">Place Order</button>

                        <div class="text-center mt-3">
                            <a href="{{ route('checkout.create') }}" class="text-muted">
                                <i class="fa fa-arrow-left"></i> Back to Shipping Address
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-4">
                <div class="box" style="padding: 20px; border: 1px solid #eee; background: #fff;">
                    <h4>Order Summary</h4>
                    <hr>
                    @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item->quantity }}x {{ $item->name }}</span>
                        <span>${{ number_format($item->getPriceSum(), 2) }}</span>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Subtotal:</span>
                        <span>${{ number_format($subTotal, 2) }}</span>
                    </div>
                    @if($discountAmount > 0)
                    <div class="d-flex justify-content-between text-success">
                        <span>Discount:</span>
                        <span>-${{ number_format($discountAmount, 2) }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between font-weight-bold mt-2">
                        <span>Grand Total:</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('input[name="payment_method"]').forEach((radio) => {
        radio.addEventListener('change', function () {
            const cardDetails = document.getElementById('card-details');
            if (this.value === 'card') {
                cardDetails.style.display = 'block';
            } else {
                cardDetails.style.display = 'none';
            }
        });
    });
</script>
@endsection