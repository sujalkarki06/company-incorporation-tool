@extends('layouts.applayout')

@vite(['resources/css/index.css'])

@section('content')
<div class="landing-container">
    <div class="landing-left">
    <h1>Incorporate Your Company in Minutes</h1>
    <p>Quickly register your company online with a simple, step-by-step process.  
       Add shareholders, define capital, and get your business legally set up — all in one place.</p>
    <a href="{{ route('company.create') }}" class="start-btn">Get Started</a>
</div>

    <div class="landing-right">
        <img src="{{ asset('images/office.jpg') }}" alt="Company Illustration">
    </div>
</div>
@endsection