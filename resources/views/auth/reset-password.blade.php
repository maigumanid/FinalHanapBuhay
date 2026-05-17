@extends('layouts.app')

@section('title', 'Reset Password — Hanap Buhay')

@push('styles')
<style>
    .reset-card {
        max-width: 440px;
        margin: 4rem auto;
        background: #fff;
        border-radius: 12px;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    .reset-card h2 { font-weight: 700; color: #2c3e50; margin-bottom: 0.25rem; }
    .reset-card p  { color: #6c757d; font-size: 0.9rem; margin-bottom: 1.5rem; }
    .reset-card label { display:block; font-size:0.85rem; font-weight:600; margin-bottom:0.35rem; color:#2c3e50; }
    .reset-card input[type=email],
    .reset-card input[type=password] {
        width: 100%; padding: 0.6rem 0.9rem;
        border: 1px solid #dee2e6; border-radius: 6px;
        font-family: 'Poppins', sans-serif; font-size: 0.9rem;
        margin-bottom: 1rem; box-sizing: border-box;
    }
    .reset-card button {
        width: 100%; padding: 0.7rem;
        background: #3498db; color: #fff;
        border: none; border-radius: 6px;
        font-family: 'Poppins', sans-serif; font-weight: 600;
        cursor: pointer; font-size: 0.95rem;
    }
    .reset-card button:hover { background: #2980b9; }
    .error-msg { color: #e74c3c; font-size: 0.82rem; margin-top: -0.75rem; margin-bottom: 0.75rem; }
</style>
@endpush

@section('body')
<div style="min-height:100vh; background:#f8f9fa; font-family:'Poppins',sans-serif;">
    <div class="reset-card">
        <img src="{{ asset('images/logogogo.png') }}" alt="Hanap Buhay" style="width:48px; margin-bottom:1rem;">
        <h2>Set New Password</h2>
        <p>Enter a new password for your account.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 mb-3" style="font-size:0.85rem;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <label for="reset-email">Email</label>
            <input type="email" id="reset-email" name="email"
                   value="{{ old('email', $email ?? '') }}" required>

            <label for="reset-password">New Password</label>
            <input type="password" id="reset-password" name="password"
                   placeholder="At least 8 characters" required>

            <label for="reset-confirm">Confirm Password</label>
            <input type="password" id="reset-confirm" name="password_confirmation" required>

            <button type="submit">Reset Password</button>
        </form>
    </div>
</div>
@endsection
