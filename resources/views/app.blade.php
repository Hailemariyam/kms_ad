<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'Knowledge Management System') }}</title>
    @routes
    @vite(['resources/js/app.ts'])
    @inertiaHead

    <link rel="icon" href="{{ asset('images/img.jpg') }}" sizes="any">
</head>

<body class="antialiased">
    @inertia
</body>

</html>