@extends('layouts.app')
@section('content')

<div style="min-height:80vh; display:flex; align-items:center; background:linear-gradient(135deg,#faf6f1 0%,#f0e8dc 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <h2 class="serif" style="color:#3b2f2f;">Welcome Back</h2>
                    <p style="color:#9e8e7e; font-size:0.9rem;">Sign in to your Ayn Accessories account</p>
                </div>
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        @if($errors->any())
                        <div class="alert alert-danger mb-3" style="font-size:0.88rem;">
                            @foreach($errors->all() as $e)
                                <div>{{ $e }}</div>
                            @endforeach
                        </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember" style="font-size:0.88rem; color:#6b5b5b;">Remember me</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
                        </form>

                        <p class="text-center mt-3 mb-0" style="font-size:0.88rem; color:#9e8e7e;">
                            Don't have an account?
                            <a href="{{ route('register') }}" style="color:#c9a0a0; text-decoration:none; font-weight:600;">Register</a>
                        </p>
                    </div>
                </div>

                <div class="card mt-3" style="background:#faf6f1; border-color:#f0e8dc;">
                    <div class="card-body p-3">
                        <p class="mb-1" style="font-size:0.8rem; color:#9e8e7e; font-weight:600;">TEST ACCOUNTS</p>
                        <p class="mb-1" style="font-size:0.8rem; color:#6b5b5b;">Admin: admin@example.com / password</p>
                        <p class="mb-0" style="font-size:0.8rem; color:#6b5b5b;">User: yara@example.com / password</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
