@extends('layouts.guest')

@section('title', 'Register')

@section('content')

    <div class="container-fluid login-page p-0">

        <div class="row g-0 min-vh-100">

            <div class="col-lg-6 d-none d-lg-block left-side">

                <img src="{{ asset('images/login.png') }}" class="login-image">

                <div class="hero-text">

                    <h1>Jivana Framey</h1>

                    <p>Elevate your memories with our boutique digital framing studio.</p>

                </div>

            </div>

            <div class="col-lg-6 right-side">

                <div class="login-card">

                    <h2 class="title text-center">

                        Create <span>Account</span>

                    </h2>

                    <p class="subtitle text-center">

                        Create your account to start using Jivana Framey.

                    </p>

                    <form method="POST" action="{{ route('register') }}">

                        @csrf

                        <div class="mb-3">

                            <label>Full Name</label>

                            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                placeholder="Enter your full name" required>

                        </div>

                        <div class="mb-3">

                            <label>Email Address</label>

                            <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                                placeholder="Enter your email" required>

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input type="password" name="password" class="form-control" placeholder="Create password"
                                required>

                        </div>

                        <div class="mb-4">

                            <label>Confirm Password</label>

                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Confirm password" required>

                        </div>

                        <button type="submit" class="btn login-btn">

                            Create Account

                        </button>

                    </form>

                    <hr>

                    <div class="text-center">

                        Already have an account?

                        <a href="{{ route('login') }}">

                            Login

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection