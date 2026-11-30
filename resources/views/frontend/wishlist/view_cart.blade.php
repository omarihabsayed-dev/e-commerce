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
        </div>

        @include('frontend.partials.brands')

    </div>
</div>
@endsection