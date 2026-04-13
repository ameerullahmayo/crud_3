<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sudden Video Tools')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <style>
        body{
            background:#020617;
            color:#e5e7eb;
            font-family:system-ui,-apple-system,BlinkMacSystemFont;
        }

        .card-tool{
            background:#020617;
            border:1px solid #1e293b;
            border-radius:18px;
            padding:28px;
            box-shadow:0 30px 60px rgba(0,0,0,.45);
        }

        .form-control{
            background:#020617;
            border:1px solid #334155;
            color:#fff;
            border-radius:14px;
            padding:16px;
        }

        .form-control:focus{
            background:#020617;
            color:#fff;
            border-color:#6366f1;
            box-shadow:none;
        }

        .btn-main{
            background:linear-gradient(135deg,#6366f1,#4f46e5);
            border:none;
            border-radius:14px;
            padding:14px;
            font-weight:600;
        }

        .platform-badge{
            background:#020617;
            border:1px solid #1e293b;
            border-radius:10px;
            padding:8px 14px;
            font-size:13px;
            margin:4px;
            display:inline-block;
        }

        .result-box{
            background:#020617;
            border-radius:16px;
            padding:22px;
            display:none;
            margin-top:24px;
        }

        @media(max-width:576px){
            .card-tool{ padding:20px; }
        }
    </style>

    @stack('css')
</head>
<body>

@include('partials.navbar')

<main class="py-5">
    <div class="container">
        @yield('content')
    </div>
</main>

@include('partials.footer')
@include('partials.loader')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});
</script>
<!-- Page specific JS -->
@stack('js')

</body>
</html>