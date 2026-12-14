@extends('layouts.email')

@section('content')
    Your OTP is <strong>{{ $otp }}</strong>, it will expire in {{ $otpExpiresIn }} minutes.
@endsection
