<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Login</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Styles -->
    <style>
        body {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        /* BACKGROUND TIDAK DIUBAH */
        .main-bg {
            background: 
                linear-gradient(135deg, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.85) 100%),
                url('https://images.unsplash.com/photo-1564769625905-50e93615e769?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80') center/cover no-repeat;
            min-height: 100vh;
        }

        /* CARD HITAM */
        .glass-morphism {
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 1);
        }

        /* INPUT HITAM */
        .glass-input {
            background: rgba(0, 0, 0, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: white;
            transition: all 0.3s ease;
        }

        .glass-input:focus {
            background: rgba(0, 0, 0, 0.95);
            border-color: rgba(59, 130, 246, 0.6);
            outline: none;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        /* TEKS PUTIH */
        label, h1, p, a, span {
            color: white !important;
        }

        .text-white\/70 {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        #remember_me {
            accent-color: #3b82f6;
        }

        /* TOMBOL LOGIN */
        button[type="submit"] {
            background: linear-gradient(to right, #1e3a8a, #1e40af);
            color: white;
        }

        button[type="submit"]:hover {
            background: linear-gradient(to right, #1d4ed8, #1e3a8a);
        }
    </style>
</head>

<body class="main-bg">
    <div class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">

            <!-- LOGO -->
            <div class="flex flex-col items-center mb-6">
                <div class="w-16 h-16 bg-black/70 rounded-2xl flex items-center justify-center shadow-2xl mb-3 border border-white/20">
                     <i class="fas fa-mosque text-2xl text-white"></i>
                </div>
                <h1 class="text-2xl font-bold text-white">SholatKu</h1>
            </div>

            <!-- FORM -->
            <div class="w-full sm:max-w-md mt-6 px-6 py-8 glass-morphism rounded-3xl">

                <x-auth-session-status class="mb-4 text-green-400" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block font-medium text-sm">{{ __('Email') }}</label>
                        <input id="email" class="glass-input mt-1 w-full rounded-xl px-4 py-3"
                               type="email" name="email" required placeholder="Masukkan email Anda">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <label for="password" class="block font-medium text-sm">{{ __('Password') }}</label>
                        <input id="password" class="glass-input mt-1 w-full rounded-xl px-4 py-3"
                               type="password" name="password" required placeholder="Masukkan password Anda">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
                    </div>

                    <!-- Remember -->
                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded bg-transparent border-gray-600" name="remember">
                            <span class="ms-2 text-sm text-white/70">{{ __('Remember me') }}</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center justify-end mt-6">
                        <a class="underline text-sm text-white/70 hover:text-white" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>

                        <button type="submit" class="ms-4 inline-flex items-center px-6 py-3 rounded-xl font-semibold shadow-lg">
                            {{ __('Log in') }}
                        </button>
                    </div>

                    @if (Route::has('register'))
                    <div class="text-center mt-6">
                        <p class="text-sm text-white/70">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="underline hover:text-white font-medium">
                                Daftar di sini
                            </a>
                        </p>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</body>
</html>
