<aside class="main-sidebar">
    <!-- sidebar-->
    <section class="sidebar">

        <div class="user-profile">
            <div class="ulogo">
                <a href="{{ route('admin.index') }}">
                    <div class="d-flex align-items-center justify-content-center">
                        <img src="{{ asset('backend/images/logo-dark.png') }}" alt="">
                        <h3>Admin</h3>
                    </div>
                </a>
            </div>
        </div>

        <!-- sidebar menu-->
        <ul class="sidebar-menu" data-widget="tree">

            <li class="{{ request()->routeIs('admin.index') ? 'active' : '' }}">
                <a href="{{ route('admin.index') }}">
                    <i data-feather="pie-chart"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="treeview {{ request()->routeIs('admin.brands*') ? 'active' : '' }}">
                <a href="#">
                    <i data-feather="message-circle"></i>
                    <span>Brands</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.brands*') ? 'active' : '' }}"><a
                            href="{{ route('admin.brands.index') }}"><i class="ti-more"></i>Brand Names</a></li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                <a href="#">
                    <i data-feather="mail"></i> <span>Categories</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}"><a
                            href="{{ route('admin.categories.index') }}"><i class="ti-more"></i>Category List</a></li>
                    <li class="{{ request()->routeIs('admin.subcategories*') ? 'active' : '' }}"><a
                            href="{{ route('admin.subcategories.index') }}"><i class="ti-more"></i>SubCategory List</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.subsubcategories*') ? 'active' : '' }}"><a
                            href="{{ route('admin.subsubcategories.index') }}"><i class="ti-more"></i>Sub-SubCategory
                            List</a>
                    </li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                <a href="#">
                    <i data-feather="file"></i>
                    <span>Products</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.products.create') ? 'active' : '' }}"><a
                            href="{{ route('admin.products.create') }}"><i class="ti-more"></i>Add Product</a></li>
                    <li class="{{ request()->routeIs('admin.products.index') ? 'active' : '' }}"><a
                            href="{{ route('admin.products.index') }}"><i class="ti-more"></i>Manage
                            Products</a>
                    </li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.slider*') ? 'active' : '' }}">
                <a href="#">
                    <i data-feather="file"></i>
                    <span>Slider</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.sliders.index') ? 'active' : '' }}"><a
                            href="{{ route('admin.sliders.index') }}"><i class="ti-more"></i>Manage Slider</a></li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}">
                <a href="#">
                    <i data-feather="file"></i>
                    <span>Coupons</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.coupons.index') ? 'active' : '' }}"><a
                            href="{{ route('admin.coupons.index') }}"><i class="ti-more"></i>Manage Coupons</a></li>
                </ul>
            </li>

            <li class="treeview {{ request()->routeIs('admin.shipping*') ? 'active' : '' }}">
                <a href="#">
                    <i data-feather="file"></i>
                    <span>Shipping</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li class="{{ request()->routeIs('admin.shipping.divisions.index') ? 'active' : '' }}"><a
                            href="{{ route('admin.shipping.divisions.index') }}"><i class="ti-more"></i>Manage
                            Divisions</a></li>
                    <li class="{{ request()->routeIs('admin.shipping.districts.index') ? 'active' : '' }}"><a
                            href="{{ route('admin.shipping.districts.index') }}"><i class="ti-more"></i>Manage
                            Districts</a></li>
                    <li class="{{ request()->routeIs('admin.shipping.states.index') ? 'active' : '' }}"><a
                            href="{{ route('admin.shipping.states.index') }}"><i class="ti-more"></i>Manage
                            States</a></li>
                </ul>
            </li>

            <li class="header nav-small-cap">User Interface</li>

            <li class="treeview">
                <a href="#">
                    <i data-feather="grid"></i>
                    <span>Components</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="components_alerts.html"><i class="ti-more"></i>Alerts</a></li>
                    <li><a href="components_badges.html"><i class="ti-more"></i>Badge</a></li>
                    <li><a href="components_buttons.html"><i class="ti-more"></i>Buttons</a></li>
                </ul>
            </li>

            <li class="treeview">
                <a href="#">
                    <i data-feather="credit-card"></i>
                    <span>Cards</span>
                    <span class="pull-right-container">
                        <i class="fa fa-angle-right pull-right"></i>
                    </span>
                </a>
                <ul class="treeview-menu">
                    <li><a href="card_advanced.html"><i class="ti-more"></i>Advanced Cards</a></li>
                    <li><a href="card_basic.html"><i class="ti-more"></i>Basic Cards</a></li>
                    <li><a href="card_color.html"><i class="ti-more"></i>Cards Color</a></li>
                </ul>
            </li>

        </ul>
    </section>

    <div class="sidebar-footer">
        <!-- item-->
        <a href="javascript:void(0)" class="link" data-toggle="tooltip" title="" data-original-title="Settings"
            aria-describedby="tooltip92529"><i class="ti-settings"></i></a>
        <!-- item-->
        <a href="mailbox_inbox.html" class="link" data-toggle="tooltip" title="" data-original-title="Email"><i
                class="ti-email"></i></a>
        <!-- item-->
        <a href="javascript:void(0)" class="link" data-toggle="tooltip" title="" data-original-title="Logout"><i
                class="ti-lock"></i></a>
    </div>
</aside>