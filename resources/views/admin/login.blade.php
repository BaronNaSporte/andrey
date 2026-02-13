<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Вход в админ-панель</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#efe9dd] text-[#222a20] antialiased">
        <main class="mx-auto flex min-h-screen w-full max-w-md items-center px-6">
            <section class="w-full rounded-3xl border border-[#d7dcca] bg-[#f4ecde] p-8 shadow-xl shadow-[#2a3a23]/10">
                <h1 class="text-2xl font-semibold">Админ-панель</h1>
                <p class="mt-2 text-sm text-[#5a6555]">Вход по пользователю из базы данных.</p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit', [], false) }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
                            required
                        >
                    </div>
                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium">Пароль</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 outline-none transition focus:border-[#4f6f34]"
                            required
                        >
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm">
                        <input type="checkbox" name="remember" value="1" class="rounded border-[#cfd6c3]">
                        <span>Запомнить меня</span>
                    </label>
                    <button
                        type="submit"
                        class="w-full rounded-xl border border-[#3f5f29]/30 bg-[#4f6f34] px-4 py-2.5 font-semibold text-[#f7f2e8] transition hover:bg-[#3f5f29]"
                    >
                        Войти
                    </button>
                </form>
            </section>
        </main>
    </body>
</html>
