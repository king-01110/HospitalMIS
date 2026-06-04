<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('login')</title>

    <link rel="shortcut icon" href="../../../assets/images/favicon.svg">

    <link rel="stylesheet" href="../../assets/fonts/bootstrap/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../assets/css/main.min.css">

</head>
<body>
<div class="page-wrapper">

    <div class="auth-container">

        <div class="d-flex justify-content-center">
            @yield('form')
        </div>
    </div>
</div>
</body>
</html>
