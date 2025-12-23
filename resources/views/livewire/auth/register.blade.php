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
<div class="min-h-screen bg-black/50 flex items-center justify-center px-6">

    <!-- CARD -->
    <div class="w-full max-w-md bg-white/85 backdrop-blur-xl rounded-2xl shadow-2xl p-10">

        <!-- LOGO -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/logo.png') }}" class="w-20 h-20 object-contain">
        </div>

        <h1 class="text-3xl font-bold text-green-800 text-center mb-6">
            Daftar Akun
        </h1>

        <!-- STEP INDICATOR -->
        <div class="flex justify-center gap-2 mb-8">
            <div id="step1-indicator" class="w-8 h-2 bg-green-700 rounded-full"></div>
            <div id="step2-indicator" class="w-8 h-2 bg-gray-300 rounded-full"></div>
        </div>

        <!-- FORM REGISTER (LARAVEL LOGIC) -->
        <form method="POST" action="{{ route('register.store') }}" class="space-y-6">
            @csrf

            <!-- STEP 1 -->
            <div id="step1" class="space-y-6">

                <!-- NAME -->
                <div>
                    <label class="block text-sm font-medium text-green-800 mb-2">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full px-4 py-3 border rounded-lg
                               bg-white/90 focus:ring-2 focus:ring-green-600
                               @error('name') border-red-500 @enderror"
                    >
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <label class="block text-sm font-medium text-green-800 mb-2">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 border rounded-lg
                               bg-white/90 focus:ring-2 focus:ring-green-600
                               @error('email') border-red-500 @enderror"
                    >
                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="button"
                    onclick="nextStep()"
                    class="w-full py-3 bg-green-800 text-white rounded-full font-semibold text-lg"
                >
                    Selanjutnya
                </button>
            </div>

            <!-- STEP 2 -->
            <div id="step2" class="space-y-6 hidden">

                <!-- PASSWORD -->
                <div>
                    <label class="block text-sm font-medium text-green-800 mb-2">
                        Password
                    </label>
                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 border rounded-lg
                               bg-white/90 focus:ring-2 focus:ring-green-600
                               @error('password') border-red-500 @enderror"
                    >
                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CONFIRM PASSWORD -->
                <div>
                    <label class="block text-sm font-medium text-green-800 mb-2">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full px-4 py-3 border rounded-lg bg-white/90 focus:ring-2 focus:ring-green-600"
                    >
                </div>

                <div class="flex gap-3">
                    <button
                        type="button"
                        onclick="prevStep()"
                        class="w-full py-3 border border-green-800 text-green-800 rounded-full font-semibold"
                    >
                        Kembali
                    </button>

                    <button
                        type="submit"
                        class="w-full py-3 bg-green-800 text-white rounded-full font-semibold"
                    >
                        Daftar
                    </button>
                </div>
            </div>
        </form>

        <!-- LOGIN LINK -->
        <p class="text-center text-sm mt-6 text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-green-800 font-semibold underline">
                Login
            </a>
        </p>

    </div>
</div>

<script>
function nextStep() {
    document.getElementById('step1').classList.add('hidden');
    document.getElementById('step2').classList.remove('hidden');

    document.getElementById('step1-indicator').classList.replace('bg-green-700','bg-gray-300');
    document.getElementById('step2-indicator').classList.replace('bg-gray-300','bg-green-700');
}

function prevStep() {
    document.getElementById('step2').classList.add('hidden');
    document.getElementById('step1').classList.remove('hidden');

    document.getElementById('step2-indicator').classList.replace('bg-green-700','bg-gray-300');
    document.getElementById('step1-indicator').classList.replace('bg-gray-300','bg-green-700');
}
</script>

</body>
</html>
