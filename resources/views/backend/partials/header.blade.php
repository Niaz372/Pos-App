<div class="header">

    <div class="header-left active">
        <a href="{{ route('dashboard') }}" class="logo">
            <img src="{{asset('backend')}}/assets/img/logo.png" alt="">
        </a>
        <a href="{{ route('dashboard') }}" class="logo-small">
            <img src="{{asset('backend')}}/assets/img/logo-small.png" alt="">
        </a>
        <a id="toggle_btn" href="javascript:void(0);"></a>
    </div>

    <a id="mobile_btn" class="mobile_btn" href="#sidebar">
        <span class="bar-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
    </a>

    <ul class="nav user-menu">

        <li class="nav-item">
            <div class="top-nav-search">
                <a href="javascript:void(0);" class="responsive-search">
                    <i class="fa fa-search"></i>
                </a>
                <form action="#">
                    <div class="searchinputs">
                        <input type="text" placeholder="Search Here ...">
                        <div class="search-addon">
                            <span><img src="{{asset('backend')}}/assets/img/icons/closes.svg" alt="img"></span>
                        </div>
                    </div>
                    <a class="btn" id="searchdiv"><img src="{{asset('backend')}}/assets/img/icons/search.svg" alt="img"></a>
                </form>
            </div>
        </li>

        <li class="nav-item dropdown">
            <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-bs-toggle="dropdown">
                <img src="{{asset('backend')}}/assets/img/icons/notification-bing.svg" alt="img"> 
                <span class="badge rounded-pill">{{ $notificationCount ?? 0 }}</span>
            </a>
            <div class="dropdown-menu notifications">
                <div class="topnav-dropdown-header">
                    <span class="notification-title">Product Expiry Alerts</span>
                    <a href="javascript:void(0)" class="clear-noti"> Clear All </a>
                </div>
                <div class="noti-content">
                    <ul class="notification-list">
                        @if(isset($expiringProducts) && $expiringProducts->count() > 0)
                            @foreach($expiringProducts as $product)
                                <li class="notification-message">
                                    <a href="javascript:void(0);">
                                        <div class="media d-flex">
                                            <span class="avatar flex-shrink-0">
                                                <img alt="" src="{{asset('backend')}}/assets/img/profiles/avatar-02.jpg">
                                            </span>
                                            <div class="media-body flex-grow-1">
                                                <p class="noti-details">
                                                    <span class="noti-title" style="color: #ff0000; font-weight: bold;">[মেয়াদ শেষ]</span> 
                                                    <strong>{{ $product->name }}</strong> এর মেয়াদ 
                                                    <span class="noti-title">{{ \Carbon\Carbon::parse($product->expiry_date)->format('d M, Y') }}</span> তারিখে শেষ হবে!
                                                </p>
                                                <p class="noti-time">
                                                    <span class="notification-time">অবশিষ্ট আছে: {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($product->expiry_date)) }} দিন</span>
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        @else
                            <li class="notification-message text-center p-3">
                                <p class="text-muted m-0">আগামী ২ মাসের মধ্যে মেয়াদ শেষ হওয়ার মতো কোনো পণ্য নেই scraps।</p>
                            </li>
                        @endif
                    </ul>
                </div>
                <div class="topnav-dropdown-footer">
                    <a href="javascript:void(0);">View all Inventory Alerts</a>
                </div>
            </div>
        </li>

        <li class="nav-item dropdown has-arrow main-drop">
            <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                <span class="user-img"><img src="{{asset('backend')}}/assets/img/profiles/avator1.jpg" alt="">
                <span class="status online"></span></span>
            </a>
            <div class="dropdown-menu menu-drop-user">
                <div class="profilename">
                    <div class="profileset">
                        <span class="user-img"><img src="{{asset('backend')}}/assets/img/profiles/avator1.jpg" alt="">
                        <span class="status online"></span></span>
                        <div class="profilesets">
                            <h6>{{ auth()->user()->name }}</h6>
                            <h5>{{ ucfirst(auth()->user()->role) }}</h5>
                        </div>
                    </div>
                    <hr class="m-0">
                    <a class="dropdown-item" href="profile.html"> <i class="me-2" data-feather="user"></i> My Profile</a>
                    <a class="dropdown-item" href="generalsettings.html"><i class="me-2" data-feather="settings"></i>Settings</a>
                    <hr class="m-0">
                    <a class="dropdown-item" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <img src="{{asset('backend/assets/img/icons/log-out.svg') }}" class="me-2" alt="img"> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </li>
    </ul>

    <div class="dropdown mobile-user-menu">
        <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
        <div class="dropdown-menu dropdown-menu-right">
            <a class="dropdown-item" href="profile.html">My Profile</a>
            <a class="dropdown-item" href="generalsettings.html">Settings</a>
            <a class="dropdown-item" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('mobile-logout-form').submit();">
                <img src="{{asset('backend/assets/img/icons/log-out.svg') }}" class="me-2" alt="img"> Logout
            </a>
            <form id="mobile-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

</div>

<div class="pos-mobile-bottom-nav">
    <div class="mobile-nav-container">
        
        <a href="{{ route('dashboard') }}" class="mobile-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa fa-home"></i>
            <span>Home</span>
        </a>

        <a href="{{ route('product.index') }}" class="mobile-nav-item">
            <i class="fa fa-cube"></i>
            <span>Products</span>
        </a>

        <div class="mobile-nav-item main-sale-btn-wrapper">
            <a href="{{ route('sales.create') }}" class="mobile-main-sale-btn" title="Quick Sale">
                <i class="fa fa-plus"></i>
            </a>
            <span class="sale-btn-label">Cart</span>
        </div>

        <a href="{{ route('customers.index') }}" class="mobile-nav-item">
            <i class="fa fa-users"></i>
            <span>Customers</span>
        </a>

        @auth
            <a href="{{ route('login') }}" class="mobile-nav-item">
                <i class="fa fa-user-circle"></i>
                <span>Profile</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="mobile-nav-item">
                <i class="fa fa-sign-in"></i>
                <span>Login</span>
            </a>
        @endauth

    </div>
</div>

<style>
    /* ডিফল্ট স্ক্রিন (ডেস্কটপ) এ সম্পূর্ণ অদৃশ্য থাকবে */
    .pos-mobile-bottom-nav {
        display: none !important;
    }

    /* 📱 শুধুমাত্র মোবাইল রেসপনসিভ ভিউ (991px বা তার কম) এর জন্য */
    @media (max-width: 991px) {
        body {
            padding-bottom: 75px !important;
        }

        .pos-mobile-bottom-nav {
            display: block !important;
            position: fixed !important;
            bottom: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            height: 65px !important;
            background-color: #ffffff !important;
            box-shadow: 0 -3px 15px rgba(0, 0, 0, 0.15) !important;
            z-index: 999999 !important; /* থিমের সাইডবার বা টেবিল হেডার ওভাররাইড করার জন্য */
            border-top: 1px solid #eaeaea !important;
        }

        .mobile-nav-container {
            display: flex !important;
            justify-content: space-around !important;
            align-items: center !important;
            height: 100% !important;
            position: relative !important;
            width: 100% !important;
        }

        .mobile-nav-item {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            flex: 1 !important;
            text-align: center !important;
            color: #6c757d !important;
            text-decoration: none !important;
            font-size: 11px !important;
            font-weight: 500 !important;
        }

        .mobile-nav-item i {
            font-size: 20px !important;
            margin-bottom: 3px !important;
        }

        /* একটিভ বা হোভার কালার */
        .mobile-nav-item:hover, 
        .mobile-nav-item.active {
            color: #ff9f43 !important;
            text-decoration: none !important;
        }

        /* মাঝখানের প্লাস বাটন ডিজাইন */
        .main-sale-btn-wrapper {
            position: relative !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: flex-end !important;
            height: 100% !important;
            padding-bottom: 4px !important;
            overflow: visible !important;
        }

        .mobile-main-sale-btn {
            position: absolute !important;
            top: -22px !important;
            width: 50px !important;
            height: 50px !important;
            background: linear-gradient(135deg, #ff9f43, #ff8008) !important;
            color: #ffffff !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 4px 10px rgba(255, 159, 67, 0.4) !important;
        }

        .mobile-main-sale-btn i {
            font-size: 20px !important;
            margin: 0 !important;
            color: #ffffff !important;
        }

        .sale-btn-label {
            font-size: 11px !important;
            color: #6c757d !important;
            font-weight: 500 !important;
        }
    }
</style>