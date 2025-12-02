<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Taleo' }}</title>

    @livewireStyles
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    @include('auth.login')

    <main class="max-w-3xl mx-auto py-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
