@extends('layouts.app')

@section('title', 'Student Registration')

@section('content')
<div class="row justify-content-center mt-3">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-inline-flex p-3 mb-2">
                        <i class="bi bi-mortarboard fs-1"></i>
                    </div>
                    <h4 class="fw-bold">Student Registration</h4>
                    <p class="text-muted small">Create your library member account</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Full Name *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Nahian Ahmed">
                        </div>

                        <div class="col-md-6">
                            <label for="student_id" class="form-label fw-semibold">Student ID *</label>
                            <input type="text" class="form-control @error('student_id') is-invalid @enderror" 
                                id="student_id" name="student_id" value="{{ old('student_id') }}" required placeholder="e.g. STU-2024-001">
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email Address *</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email') }}" required placeholder="student@example.com">
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold">Phone Number *</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                id="phone" name="phone" value="{{ old('phone') }}" required placeholder="017XXXXXXXX">
                        </div>

                        <div class="col-12">
                            <label for="department" class="form-label fw-semibold">Department</label>
                            <input type="text" class="form-control @error('department') is-invalid @enderror" 
                                id="department" name="department" value="{{ old('department') }}" placeholder="e.g. Computer Science & Engineering">
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password *</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                id="password" name="password" required placeholder="Minimum 6 characters">
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Confirm Password *</label>
                            <input type="password" class="form-control" 
                                id="password_confirmation" name="password_confirmation" required placeholder="Repeat password">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold mt-4">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </button>
                </form>

                <div class="text-center mt-3">
                    <span class="small text-muted">Already registered? </span>
                    <a href="{{ route('login') }}" class="small fw-semibold text-decoration-none">Sign in</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

