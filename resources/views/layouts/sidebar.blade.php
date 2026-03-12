
{{-- resources/views/layouts/sidebar.blade.php (or wherever your sidebar is) --}}

<aside class="main-sidebar">
    <section class="sidebar">
        <div class="user-panel" style="padding: 38px 0 28px 0;">
            <div style="background: linear-gradient(135deg, #e0e7ff 0%, #f0f4ff 100%); border-radius: 19px; box-shadow: 0 6px 24px rgba(63,92,209,0.10); width: 60%; margin: 0 auto 18px auto; display: flex; align-items: center; justify-content: center; padding: 1px 0; position: relative; z-index: 1;">
                <img src="{{ asset('assets/img/Ryoshka Logo.jfif') }}" alt="Ryoshka Logo" style="width: 168%; max-width: 380px; height: auto; display: block; box-shadow: 0 4px 18px rgba(63,92,209,0.18); border: 4px solid #fff; border-radius: 18px; background: #fff; position: relative; z-index: 2; margin-top: -60px; margin-bottom: -60px;">
            </div>
        </div>

        {{-- determine role once --}}
        @php
            $role = Auth::check() ? (Auth::user()->role ?? '') : '';
            // helper closures make checks shorter
            $is = function($r) use ($role) {
                if (is_array($r)) { return in_array($role, $r); }
                return $role === $r;
            };
            // If you want to allow multiple roles to share items, use arrays: $is(['admin','manager'])
        @endphp

        <ul class="sidebar-menu" data-widget="tree">
            {{-- Everyone who is logged-in sees Dashboard --}}
            <li class="{{ request()->is('home') ? 'active' : '' }}">
    <a href="{{ url('/home') }}">
        <i class="fa fa-dashboard"></i>
        <span>Dashboard</span>
    </a>
</li>


            {{-- Admin: full access (example shows everything) --}}
            @if($is('admin'))
                <li><a href="{{ route('products.index') }}"><i class="fa fa-tag"></i> <span>Products</span></a></li>
                <li><a href="{{ route('inventory.index') }}"><i class="fa fa-cube"></i> <span>Inventory</span></a></li>
                <li><a href="{{ route('categories.index') }}"><i class="fa fa-bars"></i> <span>Category</span></a></li>
                <li><a href="{{ route('customers.index') }}"><i class="fa fa-users"></i> <span>Customer</span></a></li>
                <li><a href="{{ route('suppliers.index') }}"><i class="fa fa-truck"></i> <span>Supplier</span></a></li>
                <li><a href="{{ route('product_out.panel') }}"><i class="fa fa-laptop"></i>Order</a></li>
                <li><a href="{{ route('returns.index') }}"><i class="fa fa-arrow-circle-right"></i><span>Returns</span></a></li>
                <li><a href="{{ route('productsOut.index') }}"><i class="fa fa-archive"></i> <span>Stock Out</span></a></li>
                <li><a href="{{ route('productsIn.index') }}"><i class="fa fa-cart-plus"></i> <span>Stock In</span></a></li>
                <li><a href="{{ route('reports.index') }}"><i class="fa fa-file"></i> <span>Reports</span></a></li>
                <li><a href="{{ route('user.index') }}"><i class="fa fa-user-secret"></i> <span>System Users</span></a></li>
            @endif

            {{-- Manager: products, categories, suppliers, reports, system users, inventory --}}
            @if($is('manager'))
                <li><a href="{{ route('employees.index') }}"><i class="fa fa-user"></i> <span>Employees</span></a></li>
                <li><a href="{{ route('products.index') }}"><i class="fa fa-tag"></i> <span>Products</span></a></li>
                <li><a href="{{ route('inventory.index') }}"><i class="fa fa-cube"></i> <span>Inventory</span></a></li>
                <li><a href="{{ route('categories.index') }}"><i class="fa fa-bars"></i> <span>Category</span></a></li>
                <li><a href="{{ route('suppliers.index') }}"><i class="fa fa-truck"></i> <span>Supplier</span></a></li>
                <li><a href="{{ route('product_out.sales') }}"><i class="fa fa-money"></i>Sales</a></li>
                <li><a href="{{ route('reports.index') }}"><i class="fa fa-line-chart"></i> <span>Reports</span></a></li>
                <li class="{{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                    <a href="{{ route('audit-logs.index') }}"><i class="fa fa-history"></i> <span>Audit Logs</span></a>
                </li>
                <li><a href="{{ route('user.index') }}"><i class="fa fa-user-secret"></i> <span>System Users</span></a></li>
            @endif

            {{-- Sales associate: customers, sales/order panel, returns --}}
            @if($is('sales_associate'))
                <li class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
    <a href="{{ route('inventory.index') }}">
        <i class="fa fa-cube"></i>
        <span>Inventory</span>
    </a>
</li>

                <li class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
    <a href="{{ route('customers.index') }}">
        <i class="fa fa-users"></i>
        <span>Customer</span>
    </a>
</li>

                <li class="{{ request()->routeIs('product_out.panel') ? 'active' : '' }}">
    <a href="{{ route('product_out.panel') }}">
        <i class="fa fa-laptop"></i>
        <span>Order</span>
    </a>
</li>


                <li class="{{ request()->routeIs('product_out.sales') ? 'active' : '' }}">
    <a href="{{ route('product_out.sales') }}">
        <i class="fa fa-money"></i>
        <span>Sales</span>
    </a>
</li>


                <li class="{{ request()->routeIs('returns.*') ? 'active' : '' }}">
    <a href="{{ route('returns.index') }}">
        <i class="fa fa-arrow-circle-right"></i>
        <span>Returns</span>
    </a>
</li>

            @endif

            {{-- Inventory staff: inventory, stock in/out, product lists --}}
            @if($is('inventory_staff'))
                <li><a href="{{ route('inventory.index') }}"><i class="fa fa-cube"></i> <span>Inventory</span></a></li>
                <li><a href="{{ route('productsIn.index') }}"><i class="fa fa-cart-plus"></i> <span>Stock In</span></a></li>
                <li><a href="{{ route('productsOut.index') }}"><i class="fa fa-archive"></i> <span>Stock Out</span></a></li>
            @endif

            {{-- fallback: if you want to show some items to multiple roles you can use array syntax --}}
            {{-- Example: show Products to both manager and inventory_staff --}}
            {{-- @if($is(['manager','inventory_staff'])) ... @endif --}}

            {{-- Sign out always visible --}}
            <li class="sign-out">
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fa fa-sign-out"></i> <span>Sign Out</span>
    </a>
</li>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

        </ul>
    </section>
</aside>

{{-- keep your existing styles (paste them here or in a CSS file) --}}
<style>
.sidebar-menu > li > a {
    font-size: 1.15em !important;
    padding: 14px 18px 14px 26px !important;
    color: #fff !important;
    display: flex;
    align-items: center;
    border-radius: 8px;
    margin: 7px 10px !important;
    transition: background 0.18s, color 0.18s, transform 0.18s;
    font-weight: 500;
    letter-spacing: 0.01em;
}
.sidebar-menu > li > a > i {
    font-size: 1.25em !important;
    margin-right: 14px !important;
    width: 24px;
    text-align: center;
}
.user-panel .info p {
    font-size: 1.08em !important;
    font-weight: 600;
    margin-bottom: 2px;
    color: #fff;
    letter-spacing: 0.01em;
}
.user-panel .info a {
    font-size: 0.98em !important;
}
@media (max-width: 991px) {
    .sidebar-menu > li > a {
        font-size: 1em !important;
        padding: 10px 10px 10px 14px !important;
    }
    .sidebar-menu > li > a > i {
        font-size: 1em !important;
        margin-right: 8px !important;
        width: 18px;
    }
    .user-panel .info p {
        font-size: 0.98em !important;
    }
}
/* ===============================
   ACTIVE SIDEBAR ITEM (NO BAR)
   =============================== */
.sidebar-menu > li.active > a {
    background: rgba(255, 255, 255, 0.20) !important;
    color: #fff !important;
    box-shadow: none !important;   /* remove side bar */
}

/* Active icon */
.sidebar-menu > li.active > a > i {
    color: #fff !important;
}

/* Hover effect */
.sidebar-menu > li > a:hover {
    background: rgba(255, 255, 255, 0.14) !important;
    transform: translateX(4px);
}



</style>
