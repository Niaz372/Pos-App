<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sign Up - POS Admin</title>
    <!-- {{-- লারাভেলের অ্যাসেট পাথ ব্যবহার করা হলো --}} -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('backend')}}/assets/img/favicon.ico">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
</head>
<body class="account-page">

<div class="main-wrapper">
    <div class="account-content">
        <div class="login-wrapper">
            <div class="login-content">
                <!-- {{-- রেজিস্ট্রেশন ফর্ম শুরু --}} -->
                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="login-userset">
                        <div class="login-logo">
                            <img src="{{ asset('backend/assets/img/logo.png') }}" alt="img">
                        </div>
                        <div class="login-userheading">
                            <h3>Create an Account</h3>
                            <h4>Continue where you left off</h4>
                        </div>

                        <!-- {{-- ভ্যালিডেশন এরর দেখানোর জন্য --}} -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-login">
                            <label>Full Name</label>
                            <div class="form-addons">
                                <input type="text" name="name" placeholder="Enter your full name" value="{{ old('name') }}" required>
                                <img src="{{ asset('backend/assets/img/icons/users1.svg') }}" alt="img">
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Email</label>
                            <div class="form-addons">
                                <input type="email" name="email" placeholder="Enter your email address" value="{{ old('email') }}" required>
                                <img src="{{ asset('backend/assets/img/icons/mail.svg') }}" alt="img">
                            </div>
                        </div>

                        <div class="form-login">
                            <label>Password</label>
                            <div class="pass-group">
                                <input type="password" name="password" class="pass-input" placeholder="Enter your password" required>
                                <span class="fas toggle-password fa-eye-slash"></span>
                            </div>
                        </div>

                        {{-- কনফার্ম পাসওয়ার্ড ফিল্ডটি অবশ্যই লাগবে যদি কন্ট্রোলারে confirmed ভ্যালিডেশন থাকে --}}
                        <div class="form-login">
                            <label>Confirm Password</label>
                            <div class="pass-group">
                                <input type="password" name="password_confirmation" class="pass-input" placeholder="Confirm your password" required>
                            </div>
                        </div>

                        <div class="form-login">
                            <button type="submit" class="btn btn-login">Sign Up</button>
                        </div>

                        <div class="signinform text-center">
                            <h4>Already a user? <a href="{{ route('login') }}" class="hover-a">Sign In</a></h4>
                        </div>
                    </div>
                </form>
            </div>
            <div class="login-img">
                <img src="{{ asset('backend/assets/img/login.jpg') }}" alt="img">
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('backend/assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/feather.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('backend/assets/js/script.js') }}"></script>
</body>
</html>