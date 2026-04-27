<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PERPUSTAKAAN DIGITAL</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- CSS Custom -->
    <link rel="stylesheet" href="{{ asset('assets/admin-dashboard.css') }}">
</head>

<body class="bg-light">

    @include('layout.frontend.navbar')

   <div style="width: 100%;">
    @yield('content')
   </div>

    @include('layout.frontend.footer')

</body>
</html>