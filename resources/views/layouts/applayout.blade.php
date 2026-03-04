<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Company Incorporation</title>

    @vite(['resources/css/theme.css','resources/css/applayout.css', 'resources/js/theme.js'])
</head>
<body>

  <header>
    <a href="" class="company-name">Company Registration Tool </a>
    @include('profile.partials.header')
  </header>

    <div class="main-content">
        @yield('content')
    </div>

    <footer>
        <h3>&#169 All Rights Reseved.</h3>
    </footer>

</body>
</html>