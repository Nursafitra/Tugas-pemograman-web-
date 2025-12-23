<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body 
    class="min-h-screen bg-cover bg-center bg-no-repeat"
    style="background-image: url('{{ asset('images/bg-1.png') }}');"
>
    <!-- overlay -->
    <div class="min-h-screen bg-black/50 flex items-center justify-center px-6">

        <!-- CARD LOGIN -->
        <div class="w-full max-w-md 
                    bg-white/85 backdrop-blur-xl 
                    rounded-2xl shadow-2xl p-10">

            <!-- LOGO -->
            <div class="flex justify-center">
                <img 
                    src="{{ asset('images/logo.png') }}"
                    alt="Warung Makan Gorontalo"
                    class="w-24 h-24 object-contain"
                >
            </div>

            <!-- TITLE -->
            <h1 class="text-3xl font-bold text-green-800 text-center mb-8">
                Selamat datang!
            </h1>

            <!-- SESSION STATUS -->
            @if (session('status'))
                <div class="mb-4 text-sm text-green-700 text-center">
                    {{ session('status') }}
                </div>
            @endif

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login.store') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-green-800 mb-2">
                        Email
                    </label>
                    <input 
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="email@example.com"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                            bg-white/90
                            focus:outline-none focus:ring-2 focus:ring-green-600"
                    >

                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-green-800 mb-2">
                        Password
                    </label>
                    <input 
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                            bg-white/90
                            focus:outline-none focus:ring-2 focus:ring-green-600"
                    >

                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between text-sm text-gray-700">
                    <label class="flex items-center gap-2">
                        <input 
                            type="checkbox" 
                            name="remember"
                            class="accent-green-700"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        Remember Me
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-green-700 hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Button -->
                <button 
                    type="submit"
                    class="w-full mt-4 py-3 bg-green-800 text-white
                        rounded-full font-semibold text-lg
                        hover:bg-green-900 transition duration-300"
                >
                    Login
                </button>
            </form>

        </div>

    </div>
</body>
</html>
