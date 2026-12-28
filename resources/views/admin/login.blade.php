<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title>Admin Login | Angel Hospital</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v=13" rel="stylesheet">
</head>
<body class="hero d-flex align-items-center min-vh-100 p-3" style="padding-bottom:1rem">
<div class="container position-relative" style="max-width:440px">
    <div class="form-card">
        <div class="text-center mb-4">
            <div class="brand justify-content-center mb-3">@include('partials.logo')</div>
            <h4 class="mb-1">Admin Login</h4>
            <p class="text-muted-c small">Manage appointments, messages and testimonials</p>
        </div>
        @if($errors->any())<div class="alert alert-danger rounded-4 small">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label>
                <div class="input-icon"><i class="fa-regular fa-envelope"></i><input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div></div>
            <div class="mb-3"><label class="form-label">Password</label>
                <div class="input-icon"><i class="fa-solid fa-lock"></i><input type="password" name="password" class="form-control" required></div></div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="rem"><label class="form-check-label small" for="rem">Remember me</label></div>
            <button class="btn btn-primary-c w-100 py-3"><i class="fa-solid fa-right-to-bracket me-2"></i>Sign In</button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('home') }}" class="small"><i class="fa-solid fa-arrow-left me-1"></i>Back to website</a></div>
    </div>
</div>
</body>
</html>
