<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Perpustakaan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="w-full max-w-md px-4">

        <!-- Card Login -->
        <div class="bg-white rounded-2xl shadow-lg p-8">

            <!-- Header -->
            <div class="text-center mb-8">

                <div class="w-16 h-16 bg-slate-900 text-white rounded-2xl
                            flex items-center justify-center text-3xl mx-auto mb-4">
                    📚
                </div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Login Perpustakaan
                </h1>

                <p class="text-gray-500 text-sm mt-2">
                    Silakan masuk untuk mengakses sistem
                </p>

            </div>

            <!-- Error -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600
                            px-4 py-3 rounded-lg mb-5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                <!-- Username -->
                <div class="mb-5">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        placeholder="Masukkan username"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-slate-500
                               focus:border-transparent"
                    >

                </div>

                <!-- Password -->
                <div class="mb-6">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-slate-500
                               focus:border-transparent"
                    >

                </div>
                <button
                    type="submit"
                    class="w-full bg-slate-900 text-white py-3 rounded-lg
                           font-medium hover:bg-slate-800 transition"
                >
                    Login
                </button>
            </form>
        
        </div>
        
        <div class="text-center mt-4 text-sm">
            <span class="text-gray-500">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-slate-900 font-medium hover:underline">
                Register
            </a>
        </div>

    </div>

</body>
</html>