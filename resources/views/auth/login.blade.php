@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-2">
                        <i class="bi bi-book-half fs-1"></i>
                    </div>
                    <h4 class="fw-bold">Nahian Library System</h4>
                    <p class="text-muted small">Sign in to your account</p>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" required placeholder="Enter password">
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Sign In
                    </button>
                </form>

                <!-- Quick Demo Login Hint for Teachers/Evaluators -->
                <div class="mt-4 pt-3 border-top">
                    <p class="text-muted small fw-semibold text-center mb-2">
                        <i class="bi bi-info-circle me-1"></i>Demo Accounts (Click to Auto-fill):
                    </p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-sm btn-outline-primary text-start" onclick="fillDemo('admin@nahian.com', 'admin123')">
                            <i class="bi bi-shield-lock-fill me-1"></i><strong>Admin:</strong> admin@nahian.com / admin123
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success text-start" onclick="fillDemo('librarian@nahian.com', 'librarian123')">
                            <i class="bi bi-person-badge-fill me-1"></i><strong>Librarian:</strong> librarian@nahian.com / librarian123
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary text-start" onclick="fillDemo('student@nahian.com', 'student123')">
                            <i class="bi bi-mortarboard-fill me-1"></i><strong>Student:</strong> student@nahian.com / student123
                        </button>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <span class="small text-muted">New student? </span>
                    <a href="{{ route('register') }}" class="small fw-semibold text-decoration-none">Register here</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endsection

