@extends('layouts.guest')

@section('title', 'Login')

@section('content')

    <div class="container-fluid login-page p-0">

        <div class="row g-0 min-vh-100">

            <div class="col-lg-6 left-side d-none d-lg-block">

                <div class="image-wrapper">

                    <img src="{{ asset('images/login.png') }}" class="login-image">

                    <div class="overlay"></div>

                    <div class="hero-text">
                        <h1>Jivana Framey</h1>
                        <p>Elevate your memories with our boutique digital framing studio.</p>
                    </div>

                </div>

            </div>

            <div class="col-lg-6 right-side">

                <div class="login-card">

                    <div class="text-center mb-5">

                        <div class="login-logo">

                            <i class="bi bi-camera-fill"></i>

                        </div>

                        <h2 class="title">

                            Welcome Back 👋

                        </h2>

                        <p class="subtitle">

                            Login to continue creating beautiful memories with Jivana Framey.

                        </p>

                    </div>

                    @if(session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">

                        @csrf

                        <div class="mb-4">

                            <label class="form-label">
                                Email Address
                            </label>

                            <div class="input-box">

                                <i class="bi bi-envelope-fill"></i>

                                <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                    placeholder="example@email.com" required>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Password
                            </label>

                            <div class="input-box">

                                <i class="bi bi-lock-fill"></i>

                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>

                            </div>

                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <div class="form-check">

                                <input class="form-check-input" type="checkbox" name="remember" id="remember">

                                <label class="form-check-label" for="remember">
                                    Remember Me
                                </label>

                            </div>

                            <a href="{{ route('password.request') }}">
                                Forgot Password?
                            </a>

                        </div>

                        <button class="btn login-btn" type="submit">
                            Login
                        </button>

                    </form>

                    <div class="divider">

                        <span>OR CONTINUE WITH</span>

                    </div>

                    <button class="btn google-btn">

                        <i class="bi bi-google"></i>

                        Continue with Google

                    </button>
                    <div class="text-center mt-4">

                        Don't have an account?

                        <a href="{{ route('register') }}">

                            Register

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection