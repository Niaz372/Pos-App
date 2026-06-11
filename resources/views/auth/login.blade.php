<!DOCTYPE html>
<html lang="en">
<head>
    <title> Login - POS Admin</title>
    {{-- আপনার সিএসএস পাথগুলো asset() দিয়ে র‍্যাপ করুন --}}
    <link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap.min.css') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('backend')}}/assets/img/favicon.ico">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
    {{-- অন্য সব CSS একইভাবে asset() দিয়ে দিন --}}
</head>
<body class="account-page">
<div class="main-wrapper">
    <div class="account-content">
        <div class="login-wrapper">
            <div class="login-content">
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="login-userset">
                        <div class="login-userheading">
                            <h3>Sign In</h3>
                            <h4>Please login to your account</h4>
                        </div>
                        
                        {{-- এরর মেসেজ দেখানোর জন্য --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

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

                        <div class="form-login">
                            <button type="submit" class="btn btn-login">Sign In</button>
                        </div>
                        
                        <div class="signinform text-center">
                            <h4>Don’t have an account? <a href="{{ route('register') }}" class="hover-a">Sign Up</a></h4>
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
{{-- স্ক্রিপ্টগুলো একইভাবে asset() দিয়ে লিঙ্ক করুন --}}
</body>
</html>