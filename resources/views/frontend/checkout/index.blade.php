@extends('frontend.main')
@section('content')
<div class="breadcrumb">
    <div class="container">
        <div class="breadcrumb-inner">
            <ul class="list-inline list-unstyled">
                <li><a href="{{ route('index') }}">Home</a></li>
                <li class='active'>Checkout</li>
            </ul>
        </div>
    </div>
</div>

<div class="body-content">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="box" style="padding: 20px; border: 1px solid #eee; background: #fff; margin-bottom: 20px;">
                    <h4>Shipping Address</h4>
                    <hr>
                    <form id="checkoutForm" method="POST" action="{{ route('checkout.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Full Name<span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Email<span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ Auth::user()->email }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Phone Number<span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Zip Code (Optional)</label>
                                    <input type="text" name="zip_code" class="form-control">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Governorate<span class="text-danger">*</span></label>
                                    <select name="division_id" id="division_id" class="form-control" required>
                                        <option value="" disabled selected>Select Governorate</option>
                                        @foreach($divisions as $division)
                                        <option value="{{ $division->id }}">{{ $division->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>City / Area<span class="text-danger">*</span></label>
                                    <select name="district_id" id="district_id" class="form-control" required>
                                        <option value="" disabled selected>Select Governorate First</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Neighborhood<span class="text-danger">*</span></label>
                                    <select name="state_id" id="state_id" class="form-control" required>
                                        <option value="" disabled selected>Select City First</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Street Address<span class="text-danger">*</span></label>
                            <textarea name="address" class="form-control" rows="3" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block">Save & Continue to Payment</button>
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
    document.addEventListener('DOMContentLoaded', function () {
        const divisionSelect = document.getElementById('division_id');
        const districtSelect = document.getElementById('district_id');
        const stateSelect = document.getElementById('state_id');

        const allDistricts = @json($districts);
        const allStates = @json($states);

        divisionSelect.addEventListener('change', function () {
            const selectedDivision = this.value;
            districtSelect.innerHTML = '<option value="" disabled selected>Select City</option>';
            stateSelect.innerHTML = '<option value="" disabled selected>Select City First</option>';

            allDistricts.forEach(district => {
                if (district.division_id == selectedDivision) {
                    const opt = document.createElement('option');
                    opt.value = district.id;
                    opt.textContent = district.name;
                    districtSelect.appendChild(opt);
                }
            });
        });

        districtSelect.addEventListener('change', function () {
            const selectedDistrict = this.value;
            stateSelect.innerHTML = '<option value="" disabled selected>Select Neighborhood</option>';

            allStates.forEach(state => {
                if (state.district_id == selectedDistrict) {
                    const opt = document.createElement('option');
                    opt.value = state.id;
                    opt.textContent = state.name;
                    stateSelect.appendChild(opt);
                }
            });
        });
    });
</script>
@endsection