<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MicroBlog</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-950 text-white">

    <!-- Navbar -->
    <nav class="border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            <h1 class="text-2xl font-bold text-blue-500">
                MicroBlog
            </h1>

            <div class="flex items-center gap-4">

                @auth
                    <a href="{{ route('dashboard') }}"
                        class="px-5 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="text-gray-300 hover:text-white transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="px-5 py-2 rounded-lg bg-blue-500 hover:bg-blue-600 transition">
                        Register
                    </a>
                @endauth

            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-24 grid md:grid-cols-2 gap-16 items-center">

        <!-- Left Content -->
        <div>

            <h2 class="text-5xl md:text-6xl font-extrabold leading-tight">
                Partage tes idées avec le monde 🌍
            </h2>

            <p class="mt-6 text-lg leading-relaxed text-gray-400">
                Une plateforme moderne de micro-blogging développée avec Laravel 10.
                Publie des statuts, suis des utilisateurs et interagis en temps réel.
            </p>

            <div class="mt-10 flex flex-wrap gap-4">

                <a href="{{ route('register') }}"
                    class="px-6 py-3 rounded-xl bg-blue-500 hover:bg-blue-600 font-semibold transition">
                    Commencer
                </a>

                <a href="{{ route('login') }}"
                    class="px-6 py-3 rounded-xl border border-gray-700 hover:border-gray-500 transition">
                    Se connecter
                </a>

            </div>

        </div>

        <!-- Right Card -->
        <div class="relative">

            <div class="p-6 rounded-3xl border border-gray-800 bg-gray-900 shadow-2xl">

                <div class="flex items-center gap-4 mb-5">

                    <div class="w-12 h-12 rounded-full bg-blue-500"></div>

                    <div>
                        <h3 class="font-semibold">John Doe</h3>
                        <p class="text-sm text-gray-400">@johndoe</p>
                    </div>

                </div>

                <p class="text-lg text-gray-300">
                    Laravel rend le développement web tellement agréable 🚀
                </p>

                <div class="mt-6 flex gap-6 text-sm text-gray-400">
                    <span>❤️ 120</span>
                    <span>💬 18</span>
                    <span>🔁 9</span>
                </div>

            </div>

            <!-- Glow Effect -->
            <div class="absolute top-10 left-10 -z-10 w-72 h-72 rounded-full bg-blue-500/20 blur-3xl"></div>

        </div>

    </section>

    <!-- Features -->
    <section class="max-w-7xl mx-auto px-6 pb-24">

        <div class="grid md:grid-cols-3 gap-8">

            <!-- Feature -->
            <div class="p-6 rounded-2xl border border-gray-800 bg-gray-900">
                <div class="text-4xl mb-4">⚡</div>

                <h3 class="text-xl font-bold mb-3">
                    Rapide
                </h3>

                <p class="text-gray-400">
                    Architecture Laravel optimisée et expérience utilisateur fluide.
                </p>
            </div>

            <!-- Feature -->
            <div class="p-6 rounded-2xl border border-gray-800 bg-gray-900">
                <div class="text-4xl mb-4">👥</div>

                <h3 class="text-xl font-bold mb-3">
                    Social
                </h3>

                <p class="text-gray-400">
                    Follow, likes, commentaires et interactions sociales.
                </p>
            </div>

            <!-- Feature -->
            <div class="p-6 rounded-2xl border border-gray-800 bg-gray-900">
                <div class="text-4xl mb-4">🔒</div>

                <h3 class="text-xl font-bold mb-3">
                    Sécurisé
                </h3>

                <p class="text-gray-400">
                    Authentification moderne avec Laravel Breeze.
                </p>
            </div>

        </div>

    </section>

</body>
</html>