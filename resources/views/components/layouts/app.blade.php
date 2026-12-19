@props(['title' => 'Home', 'centered' => false])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900 antialiased">
    <x-navbar />
    <main @class([
        'mx-auto w-full min-w-0 max-w-6xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8',
        'flex flex-col' => $centered,
    ])>
        <x-alert />
        {{ $slot }}
    </main>
    <x-footer />
</body>
</html>
