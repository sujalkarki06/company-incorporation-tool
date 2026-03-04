@extends('layouts.applayout')

@vite(['resources/css/admin.css'])

@section('content')
<h2 class="page-title">Company List</h2>

<table class="company-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Company Name</th>
            <th>Shareholders</th>
            <th>Total Capital</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($companies as $company)
        <tr>
            <td>{{ $company->id }}</td>
            <td>{{ $company->company_name }}</td>
            <td>{{ $company->shareholders->count() }}/{{ $company->shareholder_number }}</td>
            <td>${{ number_format($company->total_capital, 2) }}</td>
            <td>
                <a href="{{ route('admin.companies.show', $company) }}" class="btn-detail">Detail</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">No companies registered yet.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection