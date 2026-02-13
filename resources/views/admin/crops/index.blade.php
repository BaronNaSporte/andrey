<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Культуры | Админ-панель</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#eee7da] text-[#21281f] antialiased">
        <main class="mx-auto w-full max-w-6xl px-6 py-10">
            <section class="rounded-3xl border border-[#d4dac8] bg-[#f3ebdd] p-8 shadow-xl shadow-[#2a3a23]/10">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-semibold">Культуры</h1>
                        <p class="mt-2 text-sm text-[#5a6654]">Управление позициями для сайта.</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.dashboard', [], false) }}" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2.5 text-sm font-semibold">
                            В панель
                        </a>
                        <a href="{{ route('admin.crops.export', [], false) }}" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2.5 text-sm font-semibold">
                            Экспорт CSV
                        </a>
                        <a href="{{ route('admin.crops.print', [], false) }}" target="_blank" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2.5 text-sm font-semibold">
                            PDF
                        </a>
                        <a href="{{ route('admin.crops.create', [], false) }}" class="rounded-xl border border-[#3f5f29]/30 bg-[#4f6f34] px-4 py-2.5 text-sm font-semibold text-[#f7f2e8]">
                            Добавить
                        </a>
                    </div>
                </div>

                @if (session('status'))
                    <div class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="mt-6 overflow-x-auto rounded-2xl border border-[#d8dece]">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-[#e8decc] text-[#33402b]">
                            <tr>
                                <th class="px-4 py-3">Название</th>
                                <th class="px-4 py-3">Фото</th>
                                <th class="px-4 py-3">Тип</th>
                                <th class="px-4 py-3">Белок</th>
                                <th class="px-4 py-3">Влажность</th>
                                <th class="px-4 py-3">Мин. партия</th>
                                <th class="px-4 py-3">Статус</th>
                                <th class="px-4 py-3 text-right">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($crops as $crop)
                                <tr class="border-t border-[#d8dece] bg-[#f5eddf]">
                                    <td class="px-4 py-3 font-semibold">{{ $crop->name }}</td>
                                    <td class="px-4 py-3">
                                        @if ($crop->image_url)
                                            <img src="{{ $crop->image_url }}" alt="{{ $crop->name }}" class="h-12 w-12 rounded-lg object-cover">
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $crop->type ?: '—' }}</td>
                                    <td class="px-4 py-3">{{ $crop->protein !== null ? $crop->protein . '%' : '—' }}</td>
                                    <td class="px-4 py-3">{{ $crop->moisture !== null ? $crop->moisture . '%' : '—' }}</td>
                                    <td class="px-4 py-3">{{ $crop->min_batch_tons ? $crop->min_batch_tons . ' т' : '—' }}</td>
                                    <td class="px-4 py-3">
                                        @if ($crop->is_active)
                                            <span class="rounded-full bg-green-100 px-2.5 py-1 text-xs text-green-700">Активна</span>
                                        @else
                                            <span class="rounded-full bg-slate-200 px-2.5 py-1 text-xs text-slate-700">Выключена</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('admin.crops.edit', $crop, false) }}" class="rounded-lg border border-[#cfd6c3] bg-[#efe6d7] px-3 py-1.5 text-xs font-semibold">
                                                Изменить
                                            </a>
                                            <form method="POST" action="{{ route('admin.crops.destroy', $crop, false) }}" onsubmit="return confirm('Удалить запись?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                                    Удалить
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="border-t border-[#d8dece] bg-[#f5eddf]">
                                    <td class="px-4 py-6 text-center text-[#5a6654]" colspan="8">Записей пока нет.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $crops->links() }}
                </div>
            </section>
        </main>
    </body>
</html>
