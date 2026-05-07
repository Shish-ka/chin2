<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="{{ asset('tailwindcss.js') }}"></script>
</head>
<body class="flex flex-col h-screen">
    @if (session()->has('ok'))
        <div class="bg-green-500 text-gray-50 py-2 text-center">
            {{ session('ok') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-500 text-gray-50 py-2 text-center">
            {{ session('error') }}
        </div>
    @endif
    <header class="bg-gray-900 text-gray-50 py-2">
        <div class="container mx-auto flex justify-between">
            <a href="{{ route('home') }}">Home</a>
            <nav class="flex gap-x-4">
                @guest
                    <a href="{{ route('login.index') }}">Login</a>
                    <a href="{{ route('register.index') }}">Register</a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('logout') }}">Exit</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-grow container mx-auto pt-8 py-2">
        {{ $slot }}
    </main>

    <footer class="bg-gray-900 text-gray-50 py-2 text-center mt-6">
        &copy;

        @php
            echo Date('Y')
        @endphp
    </footer>
</body>
</html>
