<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manish Goyalz — Financial Strategist & Agritech Founder')</title>
    <meta name="description" content="@yield('description', 'Portfolio of Manish Goyalz — financial strategist, agritech founder, and seeker.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grain">
    @yield('content')
</body>
</html>
