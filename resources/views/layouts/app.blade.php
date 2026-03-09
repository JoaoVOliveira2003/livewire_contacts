<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>
    <link rel="stylesheet" href="favicon.ico" type="image/x-con" href="{{asset('assets/images/favicon.png')}}">    
    <link rel="stylesheet" href="{{asset('assets/bootstrap/bootstrap.min.css')}}">
</head>

<body>
    {{ $slot }}
    <link rel="stylesheet" href="{{asset('assets/bootstrap/bootstrap.bundle.min.js')}}">
</body>
</html>
