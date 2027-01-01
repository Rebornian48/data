<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JKT48 Database Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('css/neo.css') }}?v=5">
    <script>if(localStorage.getItem('jkt48-dark')==='1')document.documentElement.classList.add('dark');</script>
</head>
<body class="neo-body min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-16 h-16 flex items-center justify-center text-white font-extrabold text-2xl mx-auto mb-4 rounded-2xl" style="background:var(--jkt-red, #E20514);box-shadow:0 4px 12px rgba(226,5,20,0.3);">
                48
            </div>
            <h1 class="text-3xl font-extrabold" style="color:var(--jkt-text, #020817);">JKT48 Database</h1>
            <p class="text-sm font-medium mt-1" style="color:var(--jkt-muted, #64748B);">Admin Panel Login</p>
        </div>

        <div class="p-8 rounded-2xl" style="background:var(--jkt-white);border:1px solid var(--jkt-border, #E2E8F0);box-shadow:0 4px 20px rgba(0,0,0,0.08);">
            @if ($errors->any())
                <div class="mb-6 px-4 py-3 text-sm font-bold rounded-lg" style="background:#FEE2E2;color:#991B1B;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-5">
                    <label for="username" class="block text-sm font-semibold mb-2" style="color:var(--jkt-muted, #64748B);">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                           class="w-full text-sm">
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold mb-2" style="color:var(--jkt-muted, #64748B);">Password</label>
                    <input type="password" name="password" id="password" required
                           class="w-full text-sm">
                </div>

                <button type="submit"
                        class="w-full font-bold py-3 text-sm rounded-xl text-white" style="background:var(--jkt-red, #E20514);">
                    Login
                </button>
            </form>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('dashboard') }}" class="text-sm font-semibold hover:underline" style="color:var(--jkt-muted, #64748B);">
                &larr; Kembali ke beranda
            </a>
        </div>
    </div>
</body>
</html>
