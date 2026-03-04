@extends('layouts.applayout')

@vite(['resources/css/admin.css'])

@section('content')

<div class="admin-container">

    <h2 class="page-title">Company Details</h2>

    {{-- Company Information Card --}}
    <div class="detail-card">
        <h3>Company Information</h3>

        <div class="info-grid">
            <div>
                <span class="label">Company Name:</span>
                <span class="value">{{ $company->company_name }}</span>
            </div>

            <div>
                <span class="label">Total Capital:</span>
                <span class="value">${{ number_format($company->total_capital, 2) }}</span>
            </div>

            <div>
                <span class="label">Required Shareholders:</span>
                <span class="value">{{ $company->shareholder_number }}</span>
            </div>

            <div>
                <span class="label">Registered Date:</span>
                <span class="value">{{ $company->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Shareholders Section --}}
    <div class="detail-card">
        <h3>Shareholder Information</h3>

        @if($company->shareholders->count())
        <table class="company-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Nationality</th>
                </tr>
            </thead>
            <tbody>
                @foreach($company->shareholders as $shareholder)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $shareholder->first_name }} {{ $shareholder->last_name }}</td>
                    <td>{{ $shareholder->nationality }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p class="empty-text">No shareholders registered yet.</p>
        @endif
    </div>

    <div class="back-btn-wrapper">
       <a href="javascript:history.go(-1)" class="btn-detail">Back to Dashboard</a>
</div>

</div>

@endsection