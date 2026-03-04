@extends('layouts.applayout')

@vite(['resources/css/form.css'])

@section('content')

<div class="form-wrapper">
    <div class="content">
        <h3>
    Shareholder {{ $company->shareholders->count() + 1 }}
    of
    {{ $company->shareholder_number }}
</h3>
        <form action="{{ route('shareholder.store') }}" method="post" enctype="multipart/form-data">
         @csrf

        <h1>Shareholder Registration</h1><br>


        <div class="form-group">
            <label for="first_name" class="form-label">First Name</label>
            <input type="text" class="form-box" name="first_name" required>
        </div>

        <div class="form-group">
            <label for="last_name" class="form-label">Last Name</label>
            <input type="text" class="form-box" name="last_name" required>
        </div>

        <div class="form-group">
            <label for="nationality" class="nationality">Nationality</label>
            <input type="text" class="form-box" name="nationality" required>
        </div>

        <button type="submit" class="btn">Submit</button>
    </form>
    </div>
</div>

@endsection