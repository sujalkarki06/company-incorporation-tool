@extends('layouts.applayout')

@vite(['resources/css/form.css'])

@section('content')

  <div class="form-wrapper">
    <div class="content">
      <h1>Company Registration</h1><br>
    <form action="{{ route('company.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="company_name" class="form-label">Comapnay Name</label>
            <input type="text" class="form-box" id="company_name" name="company_name"  placeholder="Company Name" required>

            @error('company_name')
              <span class="error-message">{{ $message }}</span>
            @enderror

        </div>

        <div class="form-group">
            <label for="shareholder_number" class="form-label">Number of Shareholder</label>
            <input type="number" class="form-box" id="shareholder_number" name="shareholder_number" min="1" max="10" value="1" required>
        </div>

        <div class="form-group">
            <label for="total_capital" class="form-label">Total Capital</label>
            <input type="number" class="form-box" id="total_capital" name="total_capital" min="50000" required>
        </div>

        <button type="submit" class="btn">Next</button>
    </form>
  </div>
  </div>

    @endsection