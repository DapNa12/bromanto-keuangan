<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sistem Keuangan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center">

        <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

            {{ $slot }}

        </div>

    </div>

</body>
</html>