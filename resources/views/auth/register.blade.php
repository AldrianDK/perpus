<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - Perpustakaan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center py-8">

    <div class="w-full max-w-md px-4">

        <!-- Card Register -->
        <div class="bg-white rounded-2xl shadow-lg p-8">

            <!-- Header -->
            <div class="text-center mb-8">

                <div class="w-16 h-16 bg-slate-900 text-white rounded-2xl
                            flex items-center justify-center text-3xl mx-auto mb-4">
                    📚
                </div>

                <h1 class="text-2xl font-bold text-gray-800">
                    Register Admin
                </h1>

                <p class="text-gray-500 text-sm mt-2">
                    Silakan daftarkan akun untuk mengakses sistem
                </p>

            </div>

            <!-- Error -->
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600
                            px-4 py-3 rounded-lg mb-5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('register.store') }}" method="POST">

                @csrf

                <!-- Nama Lengkap -->
                <div class="mb-5">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        name="nama_admin"
                        value="{{ old('nama_admin') }}"
                        required
                        placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-slate-500
                               focus:border-transparent"
                    >

                </div>

                <!-- Username -->
                <div class="mb-5">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Username
                    </label>

                    <input
                        type="text"
                        name="username_admin"
                        value="{{ old('username_admin') }}"
                        required
                        placeholder="Masukkan username"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-slate-500
                               focus:border-transparent"
                    >

                </div>

                <!-- Email -->
                <div class="mb-5">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email_admin"
                        value="{{ old('email_admin') }}"
                        required
                        placeholder="Masukkan email"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-slate-500
                               focus:border-transparent"
                    >

                </div>
                
                <!-- Password -->
                <div class="mb-5">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password_admin"
                        required
                        placeholder="Minimal 8 karakter"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-slate-500
                               focus:border-transparent"
                    >

                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-6">

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        name="password_admin_confirmation"
                        required
                        placeholder="Ulangi password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg
                               focus:outline-none focus:ring-2 focus:ring-slate-500
                               focus:border-transparent"
                    >

                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="w-full bg-slate-900 text-white py-3 rounded-lg
                           font-medium hover:bg-slate-800 transition"
                >
                    Daftar
                </button>

            </form>

        </div>

        <!-- Login Link -->
        <div class="text-center mt-4 text-sm">
            <span class="text-gray-500">Sudah punya akun?</span>
            <a href="{{ route('login') }}"
               class="text-slate-900 font-semibold hover:underline">
                Login
            </a>
        </div>

    </div>

</body>
</html>