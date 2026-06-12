@extends('layouts.app')
@section('content')

<div style="min-height:80vh; display:flex; align-items:center; background:linear-gradient(135deg,#faf6f1 0%,#f0e8dc 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <h2 class="serif" style="color:#3b2f2f;">Create Account</h2>
                    <p style="color:#9e8e7e; font-size:0.9rem;">Join Ayn Accessories today</p>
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

                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password <span style="color:#9e8e7e; font-weight:400;">(min. 8 characters)</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">Create Account</button>
                        </form>

                        <p class="text-center mt-3 mb-0" style="font-size:0.88rem; color:#9e8e7e;">
                            Already have an account?
                            <a href="{{ route('login') }}" style="color:#c9a0a0; text-decoration:none; font-weight:600;">Sign In</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
