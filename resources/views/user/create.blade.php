@extends('layouts.app')

@section('content')
@if(auth()->check() && auth()->user()->usertype == 1)
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4" style="max-width: 1200px; margin: 0 auto;">
            <h3 class="mb-0 form-label">Create User</h3>
            <button type="submit" form="user-create-form" class="btn btn-primary">Save User</button>
        </div>
    <form id="user-create-form" action="{{ route('user.store') }}" method="POST" novalidate>
    
            @csrf
            @if(session('success'))
                <div class="alert alert-success" style="max-width: 1200px; margin: 0 auto;">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger" style="max-width: 1200px; margin: 0 auto;">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="row justify-content-center" style="max-width: 1200px; margin: 0 auto;">
                <!-- Left Card: User Details -->
                <div class="col-md-6 mb-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3 form-label">User Details</h5>
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Enter Full name">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="Enter Email">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" required placeholder="Enter Phone Number">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required placeholder="Enter Username">
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="usertype" class="form-label">Role</label>
                                <select name="usertype" class="form-select @error('usertype') is-invalid @enderror" required>
                                    <option value="">Select Role</option>
                                    <option value="admin" {{ old('usertype') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="employee" {{ old('usertype') == 'employee' ? 'selected' : '' }}>Employee</option>
                                </select>
                                @error('usertype')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Card: Create Password -->
                <div class="col-md-6 mb-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3 form-label">Create Password</h5>
                            <div class="mb-3">
                                <label for="password" class="form-label">Create Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Password">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="fa fa-eye"></i></button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Confirm Password">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm"><i class="fa fa-eye"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ...existing code...

            // Role selection validation
            const userForm = document.getElementById('user-create-form');
            userForm.addEventListener('submit', function(e) {
                const usertype = userForm.querySelector('select[name="usertype"]');
                if (!usertype.value) {
                    alert('Please select a role before saving the user.');
                    usertype.focus();
                    e.preventDefault();
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const togglePassword = document.getElementById('togglePassword');
            const passwordConfirmInput = document.getElementById('password_confirmation');
            const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });

            togglePasswordConfirm.addEventListener('click', function() {
                const type = passwordConfirmInput.type === 'password' ? 'text' : 'password';
                passwordConfirmInput.type = type;
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        });
    </script>
@else
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="alert alert-danger w-100 text-center" style="max-width: 500px;">You are not authorized to view this page.</div>
    </div>
@endif
@endsection
