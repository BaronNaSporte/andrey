<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Редактировать культуру | Админ-панель</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#eee7da] text-[#21281f] antialiased">
        <main class="mx-auto w-full max-w-4xl px-6 py-10">
            <section class="rounded-3xl border border-[#d4dac8] bg-[#f3ebdd] p-8 shadow-xl shadow-[#2a3a23]/10">
                <div class="flex items-center justify-between gap-3">
                    <h1 class="text-2xl font-semibold">Редактировать культуру</h1>
                    <a href="{{ route('admin.crops.index', [], false) }}" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2 text-sm font-semibold">
                        К списку
                    </a>
                </div>

                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.crops.update', $crop, false) }}" enctype="multipart/form-data" class="mt-6 space-y-6">
                    @csrf
                    @method('PUT')
                    @include('admin.crops.form', ['crop' => $crop])

                    <button
                        type="submit"
                        class="rounded-xl border border-[#3f5f29]/30 bg-[#4f6f34] px-5 py-2.5 text-sm font-semibold text-[#f7f2e8]"
                    >
                        Обновить
                    </button>
                </form>
            </section>
        </main>
    </body>
</html>
