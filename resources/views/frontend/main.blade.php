<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="keywords" content="MediaCenter, Template, eCommerce">
    <meta name="robots" content="all">
    <title>Flipmart premium HTML5 & CSS3 Template</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Bootstrap Core CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap.min.css') }}">

    <!-- Customizable CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/blue.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/owl.transitions.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/rateit.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Icons/Glyphs -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/font-awesome.css') }}">

    <!-- Fonts -->
    <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500,700' rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,400italic,600,600italic,700,700italic,800'
        rel='stylesheet' type='text/css'>
    <link href='https://fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
</head>

<body class="cnt-home">
    <!-- ============================================== HEADER ============================================== -->
    @include('frontend.partials.header')

    <!-- ============================================== HEADER : END ============================================== -->
    @yield('content')
    <!-- /#top-banner-and-menu -->

    <!-- ============================================================= FOOTER ============================================================= -->
    @include('frontend.partials.footer')
    <!-- ============================================================= FOOTER : END============================================================= -->

    <!-- For demo purposes – can be removed on production -->

    <!-- For demo purposes – can be removed on production : End -->

    <!-- JavaScripts placed at the end of the document so the pages load faster -->
    <script src="{{ asset('frontend/assets/js/jquery-1.11.1.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-hover-dropdown.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/echo.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.easing-1.3.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-slider.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/jquery.rateit.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('frontend/assets/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/scripts.js') }}"></script>


    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document"
            style="width: 800px !important; max-width: 95%; margin: 30px auto !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><strong id="product_name"></strong></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="closeModal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card" style="width: 18rem;">

                                <img src="" class="card-img-top" alt="" style="height: 200px; width: 200px;"
                                    id="thumbnail">
                                <div class="card-body">

                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <ul class="list-group">
                                <li class="list-group-item">Product Price: <strong class="text-danger">$<span
                                            id="pprice"></span></strong> <del id="oldPrice">$</del></li>
                                <li class="list-group-item">Product Code: <strong id="code"></strong></li>
                                <li class="list-group-item">Category: <strong id="category"></strong></li>
                                <li class="list-group-item">Brand: <strong id="brand"></strong></li>
                                <li class="list-group-item">Stock: <span class="badge badge-pill badge-success"
                                        id="available"></span> <span class="badge badge-pill badge-success"
                                        id="out"></span></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group" id="colorArea">
                                <label for="color">Choose Color</label>
                                <select class="form-control" id="color" name="color">
                                </select>
                            </div>
                            <div class="form-group" id="sizeArea">
                                <label for="size">Choose Size</label>
                                <select class="form-control" id="size" name="size">
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="quantity">Quantity</label>
                                <input type="number" class="form-control" id="quantity" value="1" min="1">
                            </div>
                            <input type="hidden" id="productId">
                            <button type="submit" class="btn btn-primary mb-2" onclick="addToCart()">Add to
                                Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })

        function productView(id) {
            $.ajax({
                type: 'GET',
                url: '/product/view/modal/' + id,
                dataType: 'JSON',
                success: function (data) {
                    $('#product_name').text(data.product.name);
                    $('#code').text(data.product.product_code);
                    $('#category').text(data.product.category.name);
                    $('#brand').text(data.product.brand.name);
                    $('#stock').text(data.product.stock_quantity);
                    $('#thumbnail').attr('src', data.product.thumbnail);
                    $('#productId').val(id);
                    $('#quantity').val(1);



                    if (data.product.price && data.product.discount_price > 0) {
                        $('#pprice').text(data.product.discount_price);
                        $('#oldPrice').text(data.product.price).show();
                    } else {
                        $('#pprice').text(data.product.price);
                        $('#oldPrice').text(data.product.discount_price).hide();

                    }

                    if (data.product.stock_quantity && data.product.stock_quantity > 0) {
                        $('#available').text('Available').show();
                        $('#out').text('Out of Stock').hide();

                    } else {
                        $('#out').text('Out of Stock').show();
                        $('#available').text('Available').hide();
                    }

                    $('select[name="color"]').empty();
                    $('select[name="color"]').append('<option value="" selected disabled>--Select Color--</option>');
                    if (data.product.product_color) {
                        let colors = data.product.product_color.split(',');
                        $.each(colors, function (key, value) {
                            $('select[name="color"]').append('<option value="' + value.trim() + '">' + value.trim() + '</option>');
                        });
                    } else {
                        $('#colorArea').hide();

                    }

                    $('select[name="size"]').empty();
                    $('select[name="size"]').append('<option value="" selected disabled>--Select Size--</option>');
                    if (data.product.product_size) {
                        let size = data.product.product_size.split(',');
                        $.each(size, function (key, value) {
                            $('select[name="size"]').append('<option value="' + value.trim() + '">' + value.trim() + '</option>');
                        });
                    } else {
                        $('#sizeArea').hide();
                    }
                }
            })
        }

        function addToCart() {
            var product_name = $('#product_name').text();
            var id = $('#productId').val();
            var color = $('#color option:selected').text();
            var size = $('#size option:selected').text();
            var quantity = $('#quantity').val();

            $.ajax({
                type: 'POST',
                dataType: 'JSON',
                url: '/cart/data/store/' + id,
                data: {
                    color: color,
                    size: size,
                    quantity: quantity,
                    product_name: product_name,
                },
                success: function (data) {
                    $('#closeModal').click();

                    var toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        draggable: true,
                    });

                    if (data.status === 'success') {
                        miniCart();
                        toast.fire({ icon: 'success', title: data.message });
                    } else {
                        toast.fire({ icon: 'error', title: data.error || data.message || 'Something went wrong' });
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Request failed',
                        text: xhr.status + ' ' + xhr.statusText,
                    });
                }
            });
        }
    </script>

    <script type="text/javascript">
        function miniCart() {
            $.ajax({
                type: 'GET',
                url: '/product/mini/cart',
                dataType: 'JSON',
                success: function (response) {
                    var miniCart = "";
                    var fallbackImage = "{{ asset('frontend/assets/images/cart.jpg') }}";
                    var storageUrl = "{{ asset('storage') }}";

                    $.each(response.items, function (key, value) {
                        var productUrl = value.slug ? '/product/' + value.slug : '#';
                        var imageUrl = value.image
                            ? (value.image.startsWith('http') ? value.image : storageUrl + '/' + value.image)
                            : fallbackImage;
                        var attributes = [value.color, value.size].filter(Boolean).join(' / ');

                        miniCart += `
                    <div class="cart-item product-summary" data-row-id="${value.rowId}">
                        <div class="row">
                            <div class="col-xs-4">
                                <div class="image"> 
                                    <a href="${productUrl}"><img src="${imageUrl}" alt="${value.name}"></a>
                                </div>
                            </div>
                            <div class="col-xs-7">
                                <h3 class="name"><a href="${productUrl}">${value.name}</a></h3>
                                <div class="price">${value.quantity} &times; $${Number(value.price).toFixed(2)}</div>
                                ${attributes ? `<div class="cart-attributes">${attributes}</div>` : ''}
                            </div>
                            <div class="col-xs-1 action"> 
                                <a href="#" class="remove-from-cart" data-row-id="${value.rowId}">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                    <hr>`;
                    });

                    if (!miniCart) {
                        miniCart = '<div class="text-center m-t-10 m-b-10">Your cart is empty.</div>';
                    }

                    $('#miniCart').html(miniCart);
                    $('#cart-count').text(response.totalQuantity);
                    $('#cart-total').text(Number(response.total).toFixed(2));
                    $('#cart-subtotal').text('$' + Number(response.subTotal).toFixed(2));
                },
                error: function (xhr) {
                    console.error('Mini cart request failed', xhr);
                }
            })
        }

        miniCart();

        $(document).on('click', '.remove-from-cart', function (e) {
            e.preventDefault();
            var rowId = $(this).data('row-id');
            var url = '/cart/remove/' + rowId;

            $.ajax({
                type: 'DELETE',
                url: url,
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    miniCart();

                    var toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                    toast.fire({ icon: 'success', title: response.message });
                },
                error: function (xhr) {
                    console.error('Remove failed', xhr);
                }
            });
        });
    </script>

    <script type="text/javascript">
        function addToWishList(product_id) {
            $.ajax({
                type: "POST",
                dataType: "JSON",
                url: "/add-to-wishlist/" + product_id,
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (data) {
                    if (data.status === 'success') {
                        var toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                        toast.fire({ icon: 'success', title: data.message });
                    }
                    else {
                        var toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                        });
                        toast.fire({ icon: 'error', title: data.message });
                    }
                }
            });
        }
    </script>

    <script type="text/javascript">
        function wishlist() {
            $.ajax({
                type: 'GET',
                url: '/get-wishlist-products',
                dataType: 'JSON',
                success: function (response) {
                    var wishlistHtml = "";
                    var fallbackImage = "{{ asset('frontend/assets/images/cart.jpg') }}";
                    var storageUrl = "{{ asset('storage') }}";

                    $.each(response, function (key, value) {
                        var product = value.product;
                        if (!product) return;

                        var productUrl = product.slug ? '/product/' + product.slug : '#';
                        var imageUrl = product.thumbnail
                            ? (product.thumbnail.startsWith('http') ? product.thumbnail : storageUrl + '/' + product.thumbnail)
                            : fallbackImage;

                        var displayPrice = product.discount_price > 0 ? product.discount_price : product.price;
                        var oldPrice = product.discount_price > 0 ? `<span>$${Number(product.price).toFixed(2)}</span>` : '';

                        wishlistHtml += `<tr>
                                <td class="col-md-2">
                                    <img src="${imageUrl}" alt="${product.name}" style="max-width: 80px;">
                                </td>
                                <td class="col-md-7">
                                    <div class="product-name">
                                        <a href="${productUrl}">${product.name}</a>
                                    </div>
                                    <div class="price">
                                        $${Number(displayPrice).toFixed(2)}
                                        ${oldPrice}
                                    </div>
                                </td>
                                <td class="col-md-2">
                                    <button type="button" class="btn btn-primary btn-sm" 
                                            data-toggle="modal" 
                                            data-target="#exampleModal" 
                                            id="${product.id}" 
                                            onclick="productView(this.id)">
                                        <i class="fa fa-shopping-cart"></i> Add to cart
                                    </button>
                                </td>
                                <td class="col-md-1 close-btn text-center">
                                    <button type="button" id="${product.id}" class="btn btn-primary btn-sm" onclick="wishlistRemove(this.id)" data-product-id="${product.id}">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </td>
                        </tr>`;
                    });

                    if (wishlistHtml === "") {
                        wishlistHtml = '<tr><td colspan="4" class="text-center m-t-10 m-b-10">Your wishlist is empty.</td></tr>';
                    }

                    $('#wishlist').html(wishlistHtml);
                },
                error: function (xhr) {
                    console.error('Wishlist request failed', xhr);
                }
            })
        }

        wishlist();

        function wishlistRemove(productId) {
            $.ajax({
                type: 'DELETE',
                url: '/remove-from-wishlist/' + productId,
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    wishlist();

                    var toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                    toast.fire({ icon: 'success', title: response.message });
                },
                error: function (xhr) {
                    console.error('Remove failed', xhr);
                }
            });
        }
    </script>
    <!-- Load Cart -->
    <script type="text/javascript">
        function cart() {
            $.ajax({
                type: 'GET',
                url: '/get-cart-products',
                dataType: 'JSON',
                success: function (response) {
                    var cartHtml = "";
                    var fallbackImage = "{{ asset('frontend/assets/images/cart.jpg') }}";
                    var storageUrl = "{{ asset('storage') }}";

                    $.each(response.items, function (key, value) {
                        var productUrl = value.slug ? '/product/' + value.slug : '#';
                        var imageUrl = value.image
                            ? (value.image.startsWith('http') ? value.image : storageUrl + '/' + value.image)
                            : fallbackImage;

                        var colorText = value.color && !value.color.includes('Select') ? value.color : '-';
                        var sizeText = value.size && !value.size.includes('Select') ? value.size : '-';

                        cartHtml += `<tr data-row-id="${value.rowId}">
                        <td class="cart-romove item">
                            <img src="${imageUrl}" alt="${value.name}" style="max-width: 60px;">
                        </td>
                        <td class="cart-description item">
                            <div class="product-name">
                                <a href="${productUrl}">${value.name}</a>
                            </div>
                        </td>
                        <td class="cart-product-name item">
                            ${colorText}
                        </td>
                        <td class="cart-edit item">
                            ${sizeText}
                        </td>
                        <td class="cart-qty item">
                            <div class="input-group" style="width: 120px;">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-danger btn-sm qty-minus" 
                                            data-row-id="${value.rowId}" 
                                            ${value.quantity <= 1 ? 'disabled' : ''}>
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </span>
                                <input type="number" class="form-control cart-qty-input text-center" 
                                    data-row-id="${value.rowId}" 
                                    value="${value.quantity}" min="1">
                                <span class="input-group-btn">
                                    <button type="button" class="btn btn-success btn-sm qty-plus" data-row-id="${value.rowId}">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </span>
                            </div>
                        </td>
                        <td class="cart-sub-total item">
                            $${Number(value.lineTotal).toFixed(2)}
                        </td>
                        <td class="cart-total last-item text-center">
                            <button type="button" class="btn btn-primary btn-sm remove-from-cart" 
                                    data-row-id="${value.rowId}" onclick="cartRemove('${value.rowId}')">
                                <i class="fa fa-times"></i>
                            </button>
                        </td>
                    </tr>`;
                    });

                    if (cartHtml === "") {
                        cartHtml = '<tr><td colspan="7" class="text-center m-t-10 m-b-10">Your cart is empty.</td></tr>';
                    }

                    $('#cartPage').html(cartHtml);

                    $('#cart-total').text(Number(response.total).toFixed(2));
                    $('#cart-subtotal').text('$' + Number(response.subTotal).toFixed(2));
                },
                error: function (xhr) {
                    console.error('Cart request failed', xhr);
                }
            })
        }

        cart();

        function cartRemove(productId) {
            $.ajax({
                type: 'DELETE',
                url: '/remove-from-cart/' + productId,
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    cart();
                    if (typeof miniCart === "function") miniCart();

                    $('#subtotal-display').text('$' + response.subTotal.toFixed(2));
                    $('#total-display').text('$' + response.total.toFixed(2));

                    if (response.isEmpty) {
                        $('#discount-row').hide();

                        var newFormHtml = `
                    <div class="form-group" style="margin-bottom: 0; flex: 1;">
                        <input type="text" name="code" id="coupon_code"
                            class="form-control unicase-form-control text-input"
                            placeholder="Your Coupon.." value="">
                    </div>
                    <button type="button" class="btn-upper btn btn-primary" style="margin: 0; white-space: nowrap;"
                        onclick="applyCoupon()">
                        APPLY
                    </button>
                `;

                        $('#coupon-form').html(newFormHtml);

                    } else if (response.discount > 0) {
                        $('#discount-row').show();
                        $('#discount-display').text('-$' + response.discount.toFixed(2));
                    } else {
                        $('#discount-row').hide();
                    }

                    var toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                    toast.fire({ icon: 'success', title: response.message });
                },
                error: function (xhr) {
                    console.error('Remove failed', xhr);
                }
            });
        }

        $(document).on('change', '.cart-qty-input', function () {
            var rowId = $(this).data('row-id');
            var qty = $(this).val();
            updateCartQuantity(rowId, qty);
        });

        $(document).on('click', '.qty-plus', function () {
            var rowId = $(this).data('row-id');
            var input = $(this).closest('.input-group').find('.cart-qty-input');
            var qty = parseInt(input.val()) + 1;
            input.val(qty);
            updateCartQuantity(rowId, qty);
        });

        $(document).on('click', '.qty-minus', function () {
            var rowId = $(this).data('row-id');
            var input = $(this).closest('.input-group').find('.cart-qty-input');
            var qty = parseInt(input.val()) - 1;
            if (qty < 1) qty = 1;
            input.val(qty);
            updateCartQuantity(rowId, qty);
        });

        function updateCartQuantity(rowId, qty) {
            $.ajax({
                type: 'PATCH',
                url: '/cart/update/' + rowId,
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    quantity: qty
                },
                success: function (response) {
                    cart();
                    if (typeof miniCart === "function") miniCart();

                    if (response.status === 'success') {
                        $('#subtotal-display').text('$' + response.subTotal.toFixed(2));
                        $('#total-display').text('$' + response.total.toFixed(2));

                        if (response.discount > 0) {
                            $('#discount-display').text('-$' + response.discount.toFixed(2));
                        }
                    }

                    var toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1500,
                    });
                    toast.fire({ icon: 'success', title: 'Quantity updated' });
                },
                error: function (xhr) {
                    console.error('Update failed', xhr);
                }
            });
        }
    </script>
    <!-- End Load Cart -->

    <script type="text/javascript">
        function applyCoupon() {
            var couponCode = $('#coupon_code').val();
            if (!couponCode) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Please enter a coupon code.',
                });
                return;
            }

            $.ajax({
                type: 'POST',
                url: '{{ route("coupon.apply") }}',
                dataType: 'JSON',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    code: couponCode
                },
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                        });
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'An error occurred while applying the coupon.',
                    });
                }
            });
        }

        function removeCoupon() {
            $.ajax({
                type: 'DELETE',
                url: '{{ route("coupon.remove") }}',
                dataType: 'JSON',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    code: ''
                },
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                        });
                    }
                },
                error: function (xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'An error occurred while removing the coupon.',
                    });
                }
            });
        }
    </script>
    <script>
        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
            });
        @endif

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                timer: 3000,
                showConfirmButton: false
            });
        @endif
    </script>
</body>

</html>