<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                {{-- Dashboard --}}
                <li class="{{ Request::is('/') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('backend/assets/img/icons/dashboard.svg') }}" alt="img">
                        <span> Dashboard</span>
                    </a>
                </li>

                {{-- Product --}}
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('backend/assets/img/icons/product.svg') }}" alt="img">
                        <span> Product</span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                    
                        <li><a href="{{ url('/products') }}">Product List</a></li>
                        <li><a href="{{ url('/products/create') }}">Add Product</a></li>
                        <li><a href="{{ url('/categories') }}">Category List</a></li>
                       <li><a href="{{ route('category.create') }}">Add Category</a></li>
                        <li><a href="{{ route('brand.index') }}">Brand List</a></li>
                        <li><a href="{{ route('brand.create') }}">Add Brand</a></li>
                    </ul>
                </li>

                {{-- Sales --}}
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('backend/assets/img/icons/sales1.svg') }}" alt="img">
                        <span> Sales</span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ url('/sales') }}">Sales List</a></li>
                        <li class="{{ Route::is('sales.create') ? 'active' : '' }}">
                    <a href="{{ route('sales.create') }}"><i data-feather="plus-circle"></i><span> POS </span></a>
                </li>
                        <li><a href="{{ route('sales.returns.index') }}">Sales Return List</a></li>
                    </ul>
                </li>

                {{-- Purchase --}}
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('backend/assets/img/icons/purchase1.svg') }}" alt="img">
                        <span> Purchase</span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ url('/purchase') }}">Purchase List</a></li>
                        <li><a href="{{ route('purchase.create') }}">Add Purchase</a></li>
                    </ul>
                </li>

                {{-- Expense --}}
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('backend/assets/img/icons/expense1.svg') }}" alt="img">
                        <span> Expense</span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('expense.index') }}">Expense List</a></li>
                        <li><a href="{{ route('expense.create') }}">Add Expense</a></li>
                    </ul>
                </li>

                {{-- People/Users --}}
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('backend/assets/img/icons/users1.svg') }}" alt="img">
                        <span> People</span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                        <li><a href="{{ route('customers.index') }}">Customer List</a></li>
                        <li><a href="{{ route('suppliers.index') }}">Supplier List</a></li>
                        <li><a href="{{ route('users.index') }}">User List</a></li>
                    </ul>
                </li>

                    {{-- Payment --}}
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('backend/assets/img/icons/Payment.svg') }}" alt="img">
                        <span> Payment System </span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                    <li><a href="{{ route('payment-methods.index') }}">Payment Methods</a></li>
                    <li><a href="{{ route('transactions.payment.get') }}"          >Get Payment </a></li>
                    <li><a href="{{ route('transactions.bill.pay') }}"             >Pay Bills</a></li>
                    <li><a href="{{ route('transactions.index') }}"   >Transaction History</a></li>
                    </ul>
                </li>
                
                {{-- Settings --}}
                <li class="submenu">
                    <a href="javascript:void(0);">
                        <img src="{{ asset('backend/assets/img/icons/settings.svg') }}" alt="img">
                        <span> Settings</span> <span class="menu-arrow"></span>
                    </a>
                    <ul>
                    <li class="nav-item">
                  <a href="{{ route('settings.general') }}" class="nav-link">
                     
                      <span class="link-title">General Settings</span>
                  </a>
              </li>

              <li class="nav-item">
                  <a href="{{ route('tax.index') }}" class="nav-link">
                
                      <span class="link-title">Tax Rates</span>
                  </a>
              </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    
</div>