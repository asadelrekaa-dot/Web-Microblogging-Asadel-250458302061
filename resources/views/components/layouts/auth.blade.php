<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Taleo - Authentication' }}</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <style>
        body {
            font-family: Arial, sans-serif;
        }
    </style>

    @livewireStyles
</head>

<body class="bg-[#E8F5E9] text-[#333] min-h-screen flex items-center justify-center">

    {{-- AUTH CARD WRAPPER --}}
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 border border-green-100">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-green-600">Taleo</h1>
            <p class="text-gray-600 text-sm mt-1">{{ $subtitle ?? '' }}</p>
        </div>

        @yield('content')
    </div>

    @livewireScripts
</body>
</html>
