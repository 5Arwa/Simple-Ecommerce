@extends('frontend.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h3 class="text-center mb-4 fw-bold text-warning">
                    Create Account
                </h3>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                               class="form-control"
                               required>
                    </div>

                    <button class="btn btn-warning w-100 fw-bold">
                        Register
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}">Already have account?</a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
