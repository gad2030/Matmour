<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="صوتك يوصل - منصة تواصل مجتمعي لإرسال طلباتك ومقترحاتك">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'صوتك يوصل')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white text-gray-900">
    @yield('content')

    <!-- Floating Chat Widget -->
    @include('components.chat-widget')
</body>

</html>