<nav class="fixed top-0 left-0 w-full bg-white shadow z-50">
    <div class="max-w-5xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('landing') }}" class="font-bold text-xl">Taleo</a>

        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
                <a href="{{ route('profile') }}" class="hover:text-blue-600">Profile</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-500 hover:text-red-700">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:text-blue-600">Login</a>
                <a href="{{ route('register') }}" class="hover:text-blue-600">Register</a>
            @endauth
        </div>
    </div>
</nav>
