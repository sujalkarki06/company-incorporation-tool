@extends('layouts.applayout')

@vite(['resources/css/success.css '])

@section('content')
<div class="success-wrapper">
    <div class="success-card">
        <div class="success-icon">
            <svg viewBox="0 0 24 24" width="80" height="80">
                <circle cx="12" cy="12" r="11" fill="#4CAF50" stroke="#4CAF50" stroke-width="2"/>
                <path d="M8 12L11 15L16 9" stroke="white" stroke-width="3" fill="none"/>
            </svg>
        </div>
        
        <h1>Registration Completed Successfully!</h1>
        
        <p class="success-message">
            Your company and shareholders have been successfully registered in our system.
        </p>

        <div class="success-details">
            <p>You will receive a confirmation shortly with all the details.</p>
            <p><small>Reference ID: <strong>#{{ $company->id ?? 'NEW' }}-{{ date('Ymd') }}</strong></small></p>
        </div>

        <div class="action-buttons">
            <a href="{{ route('home') }}" class="btn btn-primary">
                Return to Home
            </a>
        </div>
    </div>
</div>
@endsection