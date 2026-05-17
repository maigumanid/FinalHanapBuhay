@extends('layouts.app')

@section('title', 'Check Your Email — Hanap Buhay')

@section('body')
<div style="min-height:100vh; display:flex; align-items:center; justify-content:center; font-family:'Poppins',sans-serif; background:#f8f9fa;">
    <div style="text-align:center; max-width:480px; padding:2rem;">
        <img src="{{ asset('images/logogogo.png') }}" alt="Hanap Buhay" style="width:64px; margin-bottom:1rem;">
        <h2 style="color:#2c3e50; font-weight:700;">Check Your Email</h2>
        <p style="color:#6c757d; margin:1rem 0;">
            We've sent a password reset link to your email address.
            Please check your inbox and click the link to reset your password.
        </p>
        <p style="color:#adb5bd; font-size:0.85rem; margin-bottom:2rem;">
            Didn't receive the email? Check your spam folder, or
            <a href="{{ route('home') }}" style="color:#3498db;">go back</a> to try again.
        </p>
        <a href="{{ route('home') }}"
           style="background:#3498db; color:#fff; border:none; padding:0.6rem 1.8rem; border-radius:6px; text-decoration:none; font-family:'Poppins',sans-serif;">
            Back to Home
        </a>
    </div>
</div>
@endsection
